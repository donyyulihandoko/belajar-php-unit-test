<?php

namespace App\Test;

use Exception;

class ProductService
{
    private ProductRepository $repository;

    public function __construct($repository)
    {
        $this->repository = $repository;
    }

    public function registerProduct(Product $product): Product
    {
        if ($this->repository->findById($product->getId() != null)) {
            throw new Exception("Product is already exist");
        }
        return $this->repository->save($product);
    }

    public function deleteProduct(string $id): void
    {
        $getProduct = $this->repository->findById($id);
        if ($getProduct === null) {
            throw new Exception("Product is not found");
        }

        $this->repository->delete($getProduct);
    }
}
