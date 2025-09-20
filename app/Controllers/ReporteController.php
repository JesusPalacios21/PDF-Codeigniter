<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Exception\Html2PdfException;
use Spipu\Html2Pdf\Exception\ExceptionFormatter;

class ReporteController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getReport1()
    {
        $html = view('reportes/reporte1');
        $html2PDF = new Html2Pdf();
        $html2PDF->writeHTML($html);
        $this->response->setHeader('Content-Type', 'application/pdf');
        $html2PDF->output();
    }

    public function getReport2()
    {
        $data = [
            "area" => "Sistemas",
            "autor" => "Jesús",
            "productos" => [
                ["id" => 1, "descripcion" => "Monitor", "precio" => 750],
                ["id" => 2, "descripcion" => "Impresora", "precio" => 500],
                ["id" => 3, "descripcion" => "WebCam", "precio" => 220],
            ],
            "estilos" => view('reportes/estilos')
        ];

        $html = view('reportes/reporte2', $data);

        try {
            $html2PDF = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8', [10, 10, 10, 10]);
            $html2PDF->writeHTML($html);
            $this->response->setHeader('Content-Type', 'application/pdf');
            $html2PDF->output('Reporte-Finanzas.pdf');
            exit();
        } catch (Html2PdfException $e) {
            $html2PDF->clean();
            $formatter = new ExceptionFormatter($e);
            echo $formatter->getMessage();
        }
    }


    public function getReport3()
    {
        $query = "
            SELECT
                SH.id,
                SH.superhero_name,
                SH.full_name,
                PB.publisher_name, AL.alignment
            FROM superhero SH
            LEFT JOIN publisher PB ON SH.publisher_id = PB.id
            LEFT JOIN alignment AL ON SH.alignment_id = AL.id
            ORDER BY PB.publisher_name
            LIMIT 150;
        ";

        $rows = $this->db->query($query)->getResultArray();

        $data = [
            "rows" => $rows,
            "estilos" => view('reportes/estilos')
        ];

        $html = view('reportes/reporte3', $data);

        try {
            $html2PDF = new Html2pdf('L', 'A4', 'es', true, 'UTF-8', [10, 10, 10, 10]);
            $html2PDF->writeHTML($html);
            $this->response->setHeader(name: 'Content-Type', value: 'application/pdf');
            $html2PDF->output('Reporte-superhero.pdf');
            exit();

        } catch (Html2PdfException $e) {
            $html2PDF->clean();
            $formatter = new ExceptionFormatter(e: $e);
            echo $formatter->getMessage();
        }
    }


    // Métodos para el Reporte 4
    public function getReport4()
    {
        $publishers = $this->db->query("SELECT id, publisher_name FROM publisher ORDER BY publisher_name")->getResultArray();
        $data = [
            'publishers' => $publishers,
        ];
        return view('reportes/reporte04', $data);
    }

    public function generarPDF()
    {
        $publisher_id = $this->request->getGet('publisher_id');
        $query = "
            SELECT 
                SH.superhero_name,
                GROUP_CONCAT(HP.power_id ORDER BY HP.power_id SEPARATOR ', ') AS poderes
            FROM superhero SH
            INNER JOIN hero_power HP ON SH.id = HP.hero_id
            WHERE SH.publisher_id = ?
            GROUP BY SH.superhero_name
            ORDER BY SH.superhero_name;
        ";

        $rows = $this->db->query($query, [$publisher_id])->getResultArray();

        $publisher_name_query = "SELECT publisher_name FROM publisher WHERE id = ?";
        $publisher_name = $this->db->query($publisher_name_query, [$publisher_id])->getRowArray()['publisher_name'];

        $data = [
            "rows" => $rows,
            "estilos" => view('reportes/estilos'),
            "publisher_name" => $publisher_name
        ];

        $html = view('reportes/pdf_heroes', $data); 

        try {
            $html2PDF = new Html2pdf('P', 'A4', 'es', true, 'UTF-8', [10, 10, 10, 10]);
            $html2PDF->writeHTML($html);
            $this->response->setHeader(name: 'Content-Type', value: 'application/pdf');
            $html2PDF->output('Reporte-heroes-' . str_replace(' ', '-', $publisher_name) . '.pdf');
            exit();

        } catch (Html2PdfException $e) {
            $html2PDF->clean();
            $formatter = new ExceptionFormatter(e: $e);
            echo $formatter->getMessage();
        }
    }


   //Metodo para el reporte 5

    public function getReport5()
    {
        return view('reportes/reporte5');
    }

    public function buscarHeroe()
    {
        $term = $this->request->getGet('term');

        if (strlen($term) < 3) {
            return $this->response->setJSON([]);
        }

        $query = "
            SELECT 
                SH.id,
                SH.superhero_name,
                SH.full_name,
                PB.publisher_name
            FROM superhero SH
            LEFT JOIN publisher PB ON SH.publisher_id = PB.id
            WHERE SH.superhero_name LIKE ?
            ORDER BY SH.superhero_name
            LIMIT 50;
        ";
        $rows = $this->db->query($query, ['%' . $term . '%'])->getResultArray();

        return $this->response->setJSON($rows);
    }
    
    public function generarPDFPoderes(int $heroId)
    {
        $hero_name_query = "SELECT superhero_name FROM superhero WHERE id = ?";
        $hero_name = $this->db->query($hero_name_query, [$heroId])->getRowArray()['superhero_name'];

        $powers_query = "
            SELECT HP.power_id 
            FROM hero_power HP 
            WHERE HP.hero_id = ? 
            ORDER BY HP.power_id
        ";
        $powers_rows = $this->db->query($powers_query, [$heroId])->getResultArray();

        $data = [
            "hero_name" => $hero_name,
            "powers" => $powers_rows,
            "estilos" => view('reportes/estilos')
        ];

        $html = view('reportes/pdf_poderes', $data);

        try {
            $html2PDF = new Html2pdf('P', 'A4', 'es', true, 'UTF-8', [10, 10, 10, 10]);
            $html2PDF->writeHTML($html);
            $this->response->setHeader(name: 'Content-Type', value: 'application/pdf');
            $html2PDF->output('poderes-' . str_replace(' ', '-', $hero_name) . '.pdf');
            exit();

        } catch (Html2PdfException $e) {
            $html2PDF->clean();
            $formatter = new ExceptionFormatter(e: $e);
            echo $formatter->getMessage();
        }
    }
}
