<?php

require_once __DIR__ . '/../Services/CountryService.php';
require_once __DIR__ . '/../Services/PdfService.php';
require_once __DIR__ . '/../Models/Country.php';
require_once __DIR__ . '/../../config/database.php';

class CountryController
{
    private $service;
    private $model;

    public function __construct()
    {
        global $pdo;

        $this->service = new CountryService();
        $this->model = new Country($pdo);
    }

    // Import country from external API
    public function import()
    {
        $input = json_decode(file_get_contents("php://input"), true);

        if (!isset($input['name'])) {
            echo json_encode([
                "status" => "error",
                "message" => "Country name is required"
            ]);
            return;
        }

        $data = $this->service->fetchCountry($input['name']);

        if (!$data) {
            echo json_encode([
                "status" => "error",
                "message" => "Country not found"
            ]);
            return;
        }

        $this->model->create($data);

        echo json_encode([
            "status" => "success",
            "data" => $data
        ]);
    }

    // Get all countries
    public function index()
    {
        $countries = $this->model->getAll();

        echo json_encode([
            "status" => "success",
            "data" => $countries
        ]);
    }

    // Get single country
    public function show($id)
    {
        $country = $this->model->getById($id);

        if (!$country) {
            echo json_encode([
                "status" => "error",
                "message" => "Country not found"
            ]);
            return;
        }

        echo json_encode([
            "status" => "success",
            "data" => $country
        ]);
    }

    // Generate PDF report
    public function report($id)
    {
        $country = $this->model->getById($id);

        if (!$country) {
            echo json_encode([
                "status" => "error",
                "message" => "Country not found"
            ]);
            return;
        }

        $pdfService = new PdfService();
        $pdf = $pdfService->generate($country);

        header("Content-Type: application/pdf");
        header("Content-Disposition: inline; filename=country_report.pdf");

        echo $pdf;
    }
}