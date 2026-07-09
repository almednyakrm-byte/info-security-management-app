<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Controller\QawaedAlDataController;
use App\Repository\QawaedAlDataRepository;
use App\Entity\QawaedAlData;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\NonUniqueResultException;

class TestQawaedAlDataController extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(QawaedAlDataRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->controller = new QawaedAlDataController($this->entityManager);
    }

    public function testGetQawaedAlData(): void
    {
        $this->repository->method('findAll')->willReturn([new QawaedAlData()]);
        $response = $this->controller->getQawaedAlData();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetQawaedAlDataById(): void
    {
        $id = 1;
        $this->repository->method('find')->with($id)->willReturn(new QawaedAlData());
        $response = $this->controller->getQawaedAlData($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetQawaedAlDataByIdNotFound(): void
    {
        $id = 1;
        $this->repository->method('find')->with($id)->willReturn(null);
        $response = $this->controller->getQawaedAlData($id);
        $this->assertEquals(Response::HTTP_NOT_FOUND, $response->getStatusCode());
    }

    public function testPostQawaedAlData(): void
    {
        $data = new QawaedAlData();
        $this->repository->method('save')->with($data)->willReturn($data);
        $response = $this->controller->postQawaedAlData($data);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPostQawaedAlDataValidationFailed(): void
    {
        $data = new QawaedAlData();
        $this->repository->method('save')->with($data)->willThrowException(new QueryException());
        $response = $this->controller->postQawaedAlData($data);
        $this->assertEquals(Response::HTTP_BAD_REQUEST, $response->getStatusCode());
    }

    public function testPutQawaedAlData(): void
    {
        $id = 1;
        $data = new QawaedAlData();
        $this->repository->method('find')->with($id)->willReturn($data);
        $this->repository->method('save')->with($data)->willReturn($data);
        $response = $this->controller->putQawaedAlData($id, $data);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPutQawaedAlDataNotFound(): void
    {
        $id = 1;
        $data = new QawaedAlData();
        $this->repository->method('find')->with($id)->willReturn(null);
        $response = $this->controller->putQawaedAlData($id, $data);
        $this->assertEquals(Response::HTTP_NOT_FOUND, $response->getStatusCode());
    }

    public function testPutQawaedAlDataValidationFailed(): void
    {
        $id = 1;
        $data = new QawaedAlData();
        $this->repository->method('find')->with($id)->willReturn($data);
        $this->repository->method('save')->with($data)->willThrowException(new QueryException());
        $response = $this->controller->putQawaedAlData($id, $data);
        $this->assertEquals(Response::HTTP_BAD_REQUEST, $response->getStatusCode());
    }

    public function testDeleteQawaedAlData(): void
    {
        $id = 1;
        $this->repository->method('find')->with($id)->willReturn(new QawaedAlData());
        $this->repository->method('remove')->with(new QawaedAlData())->willReturn(null);
        $response = $this->controller->deleteQawaedAlData($id);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteQawaedAlDataNotFound(): void
    {
        $id = 1;
        $this->repository->method('find')->with($id)->willReturn(null);
        $response = $this->controller->deleteQawaedAlData($id);
        $this->assertEquals(Response::HTTP_NOT_FOUND, $response->getStatusCode());
    }
}