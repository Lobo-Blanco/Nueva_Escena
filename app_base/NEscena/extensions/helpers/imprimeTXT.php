<?php

function formatText($cFile, $pdf) {
	$myfile = fopen($cFile, "r") or die("Unable to open file!");

	// Read one line until end-of-file
	$cadenas = array();
	$counter = 0;
	while(!feof($myfile)) {
	  $cadenas[$counter++] = fgets($myfile);
	}
	fclose($myfile);

	$arrlength = count($cadenas);
	$texto = ""; $mode = 1;

	$pdf->AddPage();

	for($x = 0; $x < $arrlength; $x++) {
		$cadenas[$x] = rtrim($cadenas[$x]);
		if (strlen($cadenas[$x]) > 0) {
			if ($cadenas[$x] == "<lines>") {
				if ($mode == 2) {
					$pdf->Ln(2);
				}
				$mode = 0;
			} elseif ($cadenas[$x] == "<info>") {
				if ($mode == 2) {
					$pdf->Ln(2);
				}
				$mode = 1;
			} elseif ($cadenas[$x] == "<list>") {
				if ($mode == 2) {
					$mode = 0;
					$pdf->Ln(2);
				} else {
					$mode = 2;
				}
			} elseif ($cadenas[$x] == "<header>") {
				$mode = 3;
			} elseif ($cadenas[$x] == "<title>") {
				$mode = 4;
			} elseif ($cadenas[$x] == "<body>") {
			} elseif ($cadenas[$x] == "</body>") {
			} else {
				$cadenas[$x] = strip_tags($cadenas[$x]);
				switch ($mode) {
					case 0:
						$pdf->SetFont('Arial','',12);
						$pdf->MultiCell(0, 5, $cadenas[$x], 0,"J");
						$pdf->Ln(2);
						break;
					case 1:
						$pdf->SetFont('Arial','',12);
						$pdf->MultiCell(0, 4, $cadenas[$x], 0,"J");
						break;
					case 2:
						$pdf->SetFont('Arial','',12);
						$pdf->SetX(20);
						$pdf->MultiCellBlt(180, 5, chr(149), $cadenas[$x], 0,"J");
						break;
					case 3:
						$pdf->SetFont('Arial','B',16);
						$pdf->MultiCell(0, 5, $cadenas[$x], 0,"J");
						$pdf->Ln(5);
						break;
					case 4:
						$pdf->Ln(5);
						$pdf->SetFont('Arial','',14);
						$pdf->MultiCell(0, 6, $cadenas[$x], 0,"J");
						$pdf->Ln(5);
						break;
				}
			}
		} else {
			$pdf->Ln(5);
		}
	}

	if ($mode == 1) { $pdf->Ln(5); }
}