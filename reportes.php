<?php
require('pdf/fpdf.php');

class PDF extends FPDF{

    //CABECERA DE PAGINA
    
    function Header(){

        //logo
        $this->Cell(-200);
        $this->Image('IMG/hds.jpg',0,-10,220);
       //letra
        $this->Ln(10);
        $this->SetFont('Arial','B',10);

        $this->Cell(-200);

    } 
    function Footer(){
    
    $this->SetFillcolor(20.05,19);
    $this->Rect(0,270,220,30,'F');
    $this->SetY(-20); //sube las letras
    $this->SetFont('Arial','',10);
    $this->SetTextColor(255,255,255);

    $this->SetX(90);
    $this->Write(5, 'Tecnico de Sistemas');
    $this->Ln();
}    
}
    $pdf = new PDF();
    $pdf->AliasNbPages();
    $pdf->AddPage();
    $pdf->SetFont('Arial','',10);

    $pdf->SetY(70);
    $pdf->SetX(45);
    $pdf->SetTextColor(255,255,255);
    $pdf->SetFillColor(79,59,120);
    $pdf->Cell(59,9, 'Nombre', 0 ,0, 'C',1);
    $pdf->Cell(17,9, 'Usuario', 0 ,0, 'C',1);
    $pdf->Cell(50,9, 'Contraseña', 0 ,1, 'C',1);

    include('db.php');
    require('db.php');

    $consulta = "SELECT *FROM usuarios";
    $resultado = mysqli_query($conexion,$consulta);

    $pdf->SetTextColor(0,0,0);
    $pdf->SetFillColor(240,245,255);
    
    While($row = $resultado->fetch_assoc()){

        $pdf->SetX(45);
        $pdf->Cell(59,9, $row['Nombre'],0,0,'C',1);
        $pdf->Cell(17,9, $row['Usuario'],0,0,'C',1);
        $pdf->Cell(59,9, $row['Contraseña'],0,1,'C',1);

    }
$pdf->Output();

?>
   