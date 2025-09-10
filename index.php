<?php

    require('fpdf/fpdf.php');
    $x = new FPDF();

    $x->AddPage();
    $x->SetFont('Arial');

    $x->Image('imagens/dupla2.jpg');
    $x->Ln(8);

    $x->write(1,utf8_decode ('Isto é melodia'));

    $x->output("disco.pdf","F");

?>