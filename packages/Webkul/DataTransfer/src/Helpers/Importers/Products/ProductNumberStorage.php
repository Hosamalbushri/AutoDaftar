<?php

namespace Webkul\DataTransfer\Helpers\Importers\Products;

use Webkul\Product\Repositories\ProductRepository;

class ProductNumberStorage
{
    private const DELIMITER = '|';

    /**
     * @var array<string, string>
     */
    protected array $items = [];

    protected array $selectColumns = [
        'id',
        'product_number',
    ];

    public function __construct(protected ProductRepository $productRepository) {}

    public function init(): void
    {
        $this->items = [];

        $this->load();
    }

    public function load(array $productNumbers = []): void
    {
        if (empty($productNumbers)) {
            $products = $this->productRepository->all($this->selectColumns);
        } else {
            $products = $this->productRepository->findWhereIn('product_number', $productNumbers, $this->selectColumns);
        }

        foreach ($products as $product) {
            $this->set($product->product_number, [
                'id' => $product->id,
                'product_number' => $product->product_number,
            ]);
        }
    }

    public function set(string $productNumber, array $data): self
    {
        $this->items[$productNumber] = implode(self::DELIMITER, [
            $data['id'],
            $data['product_number'],
        ]);

        return $this;
    }

    public function has(string $productNumber): bool
    {
        return isset($this->items[$productNumber]);
    }

    public function get(string $productNumber): ?array
    {
        if (! $this->has($productNumber)) {
            return null;
        }

        $data = explode(self::DELIMITER, $this->items[$productNumber]);

        return [
            'id' => $data[0],
        ];
    }

    public function isEmpty(): int
    {
        return empty($this->items);
    }
}
