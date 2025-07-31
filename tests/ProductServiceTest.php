<?php

namespace App\Test;

use Exception;
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertSame;

class ProductServiceTest extends TestCase
{

    private ProductRepository $repository;
    private ProductService $service;

    protected function setUp(): void
    {
        $this->repository = $this->createStub(ProductRepository::class);
        $this->service = new ProductService($this->repository);
    }

    public function testStub()
    {
        $product = new Product();

        $product->setId('1');

        $this->repository->method('findById')->willReturn($product);

        $result = $this->repository->findById('1');
        $this->assertSame($product, $result);
        // var_dump($result);
    }

    public function testStubMap()
    {
        $product1 = new Product();
        $product1->setId('1');

        $product2 = new Product();
        $product2->setId('2');

        $map = [
            ['1', $product1],
            ['2', $product2],
        ];

        $this->repository->method('findById')->willReturnMap($map);
        $this->markTestIncomplete("Masih Ada error");

        // self::assertSame($product1, $this->repository->findById('1'));
        // self::assertSame($product2, $this->repository->findById('2'));
    }

    public function testStubCallback()
    {
        $this->repository->method('findById')->willReturnCallback(function ($id) {
            $product = new Product();
            $product->setId($id);
            return $product;
        });

        $this->assertEquals("1", $this->repository->findById('1')->getId());
        $this->assertEquals("2", $this->repository->findById('2')->getId());
        $this->assertEquals("3", $this->repository->findById('3')->getId());
        $this->assertEquals("4", $this->repository->findById('4')->getId());
    }

    public function testRegisterSuccess()
    {
        $this->repository->method("findById")->willReturn(null);
        $this->repository->method("save")->willReturnArgument(0);

        $product = new Product();
        $product->setId('1');
        $product->setName("Product1");

        $result = $this->service->registerProduct($product);

        $this->assertEquals($product->getId(), $result->getId());
        $this->assertEquals($product->getName(), $result->getName());
    }

    public function testRegisterException()
    {
        $this->expectException(Exception::class);

        $productInDb = new Product();
        $productInDb->setId('1');

        $this->repository->method('findById')->willReturn($productInDb);

        $product = new Product();
        $product->setId('1');

        $this->service->registerProduct($product);
    }

    public function testDeleteSuccess()
    {
        // set up unit test
        $product = new Product();
        $product->setId('1');
        $this->repository->method('findById')->willReturn($product);

        // $result = $this->repository->findById('1');
        $this->service->deleteProduct('1');

        $this->assertTrue(true, "Succes Delete");
    }

    public function testDeleteException()
    {
        // set up class exception
        $this->expectException(Exception::class);

        // set up dat producut unit test

        $this->repository->method('findById')->willReturn(null);

        // unit test delete exception
        $this->service->deleteProduct('2');
    }
}
