<?php

namespace Webkul\DataTransfer\Helpers\Importers\Products;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Validator;
use Webkul\Attribute\Repositories\AttributeOptionRepository;
use Webkul\Attribute\Repositories\AttributeRepository;
use Webkul\Attribute\Repositories\AttributeValueRepository;
use Webkul\DataTransfer\Contracts\ImportBatch as ImportBatchContract;
use Webkul\DataTransfer\Helpers\Import;
use Webkul\DataTransfer\Helpers\Importers\AbstractImporter;
use Webkul\DataTransfer\Repositories\ImportBatchRepository;
use Webkul\Product\Repositories\ProductInventoryRepository;
use Webkul\Product\Repositories\ProductRepository;

class Importer extends AbstractImporter
{
    const ERROR_PRODUCT_NUMBER_NOT_FOUND_FOR_DELETE = 'product_number_not_found_to_delete';

    protected array $messages = [
        self::ERROR_PRODUCT_NUMBER_NOT_FOUND_FOR_DELETE => 'data_transfer::app.importers.products.validation.errors.product-number-not-found',
    ];

    protected array $permanentAttributes = ['product_number'];

    protected string $masterAttributeCode = 'product_number';

    protected mixed $attributes = [];

    protected array $validColumnNames = [
        'product_number',
        'name',
        'description',
        'price',
    ];

    public function __construct(
        protected ImportBatchRepository $importBatchRepository,
        protected AttributeRepository $attributeRepository,
        protected AttributeOptionRepository $attributeOptionRepository,
        protected ProductRepository $productRepository,
        protected ProductInventoryRepository $productInventoryRepository,
        protected AttributeValueRepository $attributeValueRepository,
        protected ProductNumberStorage $productNumberStorage
    ) {
        parent::__construct(
            $importBatchRepository,
            $attributeRepository,
            $attributeValueRepository
        );

        $this->initAttributes();
    }

    protected function initAttributes(): void
    {
        $this->attributes = $this->attributeRepository->all();

        foreach ($this->attributes as $attribute) {
            $this->validColumnNames[] = $attribute->code;
        }
    }

    protected function initErrorMessages(): void
    {
        foreach ($this->messages as $errorCode => $message) {
            $this->errorHelper->addErrorMessage($errorCode, trans($message));
        }

        parent::initErrorMessages();
    }

    protected function saveValidatedBatches(): self
    {
        $source = $this->getSource();

        $source->rewind();

        $this->productNumberStorage->init();

        while ($source->valid()) {
            try {
                $rowData = $source->current();
            } catch (\InvalidArgumentException $e) {
                $source->next();

                continue;
            }

            $this->validateRow($rowData, $source->getCurrentRowNumber());

            $source->next();
        }

        parent::saveValidatedBatches();

        return $this;
    }

    public function validateRow(array $rowData, int $rowNumber): bool
    {
        if (isset($this->validatedRows[$rowNumber])) {
            return ! $this->errorHelper->isRowInvalid($rowNumber);
        }

        $this->validatedRows[$rowNumber] = true;

        if ($this->import->action == Import::ACTION_DELETE) {
            if (! $this->isProductNumberExist($rowData['product_number'] ?? '')) {
                $this->skipRow($rowNumber, self::ERROR_PRODUCT_NUMBER_NOT_FOUND_FOR_DELETE, 'product_number');

                return false;
            }

            return true;
        }

        $validator = Validator::make($rowData, $this->getValidationRules('products', $rowData));

        if ($validator->fails()) {
            foreach ($validator->errors()->getMessages() as $attributeCode => $message) {
                $failedAttributes = $validator->failed();

                $errorCode = array_key_first($failedAttributes[$attributeCode] ?? []);

                $this->skipRow($rowNumber, $errorCode, $attributeCode, current($message));
            }
        }

        return ! $this->errorHelper->isRowInvalid($rowNumber);
    }

    public function importBatch(ImportBatchContract $batch): bool
    {
        Event::dispatch('data_transfer.imports.batch.import.before', $batch);

        if ($batch->import->action == Import::ACTION_DELETE) {
            $this->deleteProducts($batch);
        } else {
            $this->saveProductsData($batch);
        }

        $batch = $this->importBatchRepository->update([
            'state' => Import::STATE_PROCESSED,

            'summary' => [
                'created' => $this->getCreatedItemsCount(),
                'updated' => $this->getUpdatedItemsCount(),
                'deleted' => $this->getDeletedItemsCount(),
            ],
        ], $batch->id);

        Event::dispatch('data_transfer.imports.batch.import.after', $batch);

        return true;
    }

    protected function deleteProducts(ImportBatchContract $batch): bool
    {
        $this->productNumberStorage->load(Arr::pluck($batch->data, 'product_number'));

        $idsToDelete = [];

        foreach ($batch->data as $rowData) {
            if (! $this->isProductNumberExist($rowData['product_number'] ?? '')) {
                continue;
            }

            $product = $this->productNumberStorage->get($rowData['product_number']);

            $idsToDelete[] = $product['id'];
        }

        $idsToDelete = array_unique($idsToDelete);

        $this->deletedItemsCount = count($idsToDelete);

        $this->productRepository->deleteWhere([['id', 'IN', $idsToDelete]]);

        return true;
    }

    protected function saveProductsData(ImportBatchContract $batch): bool
    {
        $this->productNumberStorage->load(Arr::pluck($batch->data, 'product_number'));

        $products = [];

        foreach ($batch->data as $rowData) {
            $this->prepareProducts($rowData, $products);
        }

        $this->saveProducts($products);

        return true;
    }

    public function prepareProducts(array $rowData, array &$products): void
    {
        $productNumber = $rowData['product_number'] ?? '';

        if ($this->isProductNumberExist($productNumber)) {
            $products['update'][$productNumber] = $rowData;
        } else {
            $products['insert'][$productNumber] = [
                ...$rowData,
                'created_at' => $rowData['created_at'] ?? now(),
                'updated_at' => $rowData['updated_at'] ?? now(),
            ];
        }
    }

    public function saveProducts(array $products): void
    {
        if (! empty($products['update'])) {
            $this->updatedItemsCount += count($products['update']);

            $this->productRepository->upsert(
                $products['update'],
                $this->masterAttributeCode
            );
        }

        if (! empty($products['insert'])) {
            $this->createdItemsCount += count($products['insert']);

            $this->productRepository->insert($products['insert']);
        }
    }

    public function saveChannels(array $channels): void
    {
        $productChannels = [];

        foreach ($channels as $productNumber => $channelIds) {
            $product = $this->productNumberStorage->get($productNumber);

            foreach (array_unique($channelIds) as $channelId) {
                $productChannels[] = [
                    'product_id' => $product['id'],
                    'channel_id' => $channelId,
                ];
            }
        }

        DB::table('product_channels')->upsert(
            $productChannels,
            [
                'product_id',
                'channel_id',
            ],
        );
    }

    public function loadUnloadedProductNumbers(array $productNumbers): void
    {
        $notLoaded = [];

        foreach ($productNumbers as $productNumber) {
            if ($this->productNumberStorage->has($productNumber)) {
                continue;
            }

            $notLoaded[] = $productNumber;
        }

        if (! empty($notLoaded)) {
            $this->productNumberStorage->load($notLoaded);
        }
    }

    public function isProductNumberExist(string $productNumber): bool
    {
        return $this->productNumberStorage->has($productNumber);
    }

    protected function prepareRowForDb(array $rowData): array
    {
        return parent::prepareRowForDb($rowData);
    }
}
