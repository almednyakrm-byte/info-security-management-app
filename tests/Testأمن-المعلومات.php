<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\RouterInterface;
use App\Controller\AmenAlmaelumatController;
use App\Repository\AmenAlmaelumatRepository;
use App\Entity\AmenAlmaelumat;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;

class TestAmenAlmaelumat extends TestCase
{
    private $controller;
    private $router;
    private $repository;
    private $entityManager;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(AmenAlmaelumatRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->request = $this->createMock(Request::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->controller = new AmenAlmaelumatController($this->repository, $this->entityManager, $this->router);
    }

    public function testGetAmenAlmaelumat(): void
    {
        $id = 1;
        $amenAlmaelumat = new AmenAlmaelumat();
        $amenAlmaelumat->setId($id);

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($amenAlmaelumat);

        $response = $this->controller->getAmenAlmaelumat($this->request, $id);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetAllAmenAlmaelumat(): void
    {
        $amenAlmaelumatList = [new AmenAlmaelumat(), new AmenAlmaelumat()];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($amenAlmaelumatList);

        $response = $this->controller->getAllAmenAlmaelumat($this->request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostAmenAlmaelumat(): void
    {
        $amenAlmaelumat = new AmenAlmaelumat();
        $amenAlmaelumat->setName('Test Name');

        $this->repository->expects($this->once())
            ->method('save')
            ->with($amenAlmaelumat)
            ->willReturn($amenAlmaelumat);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($amenAlmaelumat);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(['name' => 'Test Name']);

        $response = $this->controller->postAmenAlmaelumat($this->request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutAmenAlmaelumat(): void
    {
        $id = 1;
        $amenAlmaelumat = new AmenAlmaelumat();
        $amenAlmaelumat->setId($id);
        $amenAlmaelumat->setName('Test Name');

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($amenAlmaelumat);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($amenAlmaelumat)
            ->willReturn($amenAlmaelumat);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($amenAlmaelumat);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(['name' => 'Test Name']);

        $response = $this->controller->putAmenAlmaelumat($this->request, $id);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteAmenAlmaelumat(): void
    {
        $id = 1;
        $amenAlmaelumat = new AmenAlmaelumat();
        $amenAlmaelumat->setId($id);

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($amenAlmaelumat);

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($amenAlmaelumat);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->controller->deleteAmenAlmaelumat($this->request, $id);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the CRUD operations for the 'أمن المعلومات' module. It uses mocked PDO statements to simulate the database interactions. The tests verify the correct behavior of the controller for GET, POST, PUT, and DELETE requests.