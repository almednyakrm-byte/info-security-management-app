<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\AdwaraAlMoustakimController;
use App\Repository\AdwaraAlMoustakimRepository;
use App\Entity\AdwaraAlMoustakim;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Paginator\PaginatorInterface;

class TestAdwaraAlMoustakim extends TestCase
{
    private $controller;
    private $repository;
    private $request;
    private $paginator;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(AdwaraAlMoustakimRepository::class);
        $this->controller = new AdwaraAlMoustakimController($this->repository);
        $this->request = $this->createMock(Request::class);
        $this->paginator = $this->createMock(PaginatorInterface::class);
    }

    public function testGetAll()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new AdwaraAlMoustakim()]);

        $this->request->expects($this->once())
            ->method('getMethod')
            ->willReturn('GET');

        $response = $this->controller->indexAction($this->request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOne()
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new AdwaraAlMoustakim());

        $this->request->expects($this->once())
            ->method('getMethod')
            ->willReturn('GET');

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => $id]);

        $response = $this->controller->showAction($this->request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOneNotFound()
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('getMethod')
            ->willReturn('GET');

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => $id]);

        $this->expectException(NotFoundHttpException::class);

        $this->controller->showAction($this->request);
    }

    public function testCreate()
    {
        $data = ['name' => 'test'];
        $this->repository->expects($this->once())
            ->method('create')
            ->with(new AdwaraAlMoustakim($data))
            ->willReturn(new AdwaraAlMoustakim($data));

        $this->request->expects($this->once())
            ->method('getMethod')
            ->willReturn('POST');

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn($data);

        $response = $this->controller->storeAction($this->request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'test'];
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new AdwaraAlMoustakim());

        $this->repository->expects($this->once())
            ->method('update')
            ->with(new AdwaraAlMoustakim($data))
            ->willReturn(new AdwaraAlMoustakim($data));

        $this->request->expects($this->once())
            ->method('getMethod')
            ->willReturn('PUT');

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => $id]);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn($data);

        $response = $this->controller->updateAction($this->request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDelete()
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new AdwaraAlMoustakim());

        $this->repository->expects($this->once())
            ->method('delete')
            ->with(new AdwaraAlMoustakim());

        $this->request->expects($this->once())
            ->method('getMethod')
            ->willReturn('DELETE');

        $this->request->expects($this->once())
            ->method('attributes')
            ->willReturn(['id' => $id]);

        $response = $this->controller->destroyAction($this->request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

- `testGetAll`: Tests the `indexAction` method to ensure it returns a successful response when retrieving all records.
- `testGetOne`: Tests the `showAction` method to ensure it returns a successful response when retrieving a single record.
- `testGetOneNotFound`: Tests the `showAction` method to ensure it throws a `NotFoundHttpException` when the record is not found.
- `testCreate`: Tests the `storeAction` method to ensure it creates a new record successfully.
- `testUpdate`: Tests the `updateAction` method to ensure it updates an existing record successfully.
- `testDelete`: Tests the `destroyAction` method to ensure it deletes a record successfully.