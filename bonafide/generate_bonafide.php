<?php
require_once('fpdf.php'); // Include the TCPDF library

class PDF extends FPDF {

    // Header function to add header image and date
    public function Header() {
        // Add header image (head.png)
        $this->Image('head.png', 10, 10, 190);  // Adjust as per your image size

        // Set font for the date
        $this->SetFont('helvetica', '', 12);
        $this->SetXY(150, 12);  // Position to the right
        $this->Cell(0, 10, date('d-m-Y'), 0, 1, 'R');  // Current Date at top right

        // Line break
        $this->Ln(20);
    }

    // Footer function to add footer image
    public function Footer() {
        // Go to 1.5 cm from the bottom
        $this->SetY(-30);  // Adjust the Y position to give space for signature image

        // Add footer image (foot.png)
        $this->Image('foot.png', 11, 240, 187);  // Adjust as per your image size
    }

    // Body content generation function
    public function Body($name, $enrollment_id, $branch, $year, $dob) {
        // Set font for the title (centered and bold)
        $this->SetFont('helvetica', 'B', 16);
        $this->SetXY(0, 70);  // Adjust the Y position for the center
        $this->Cell(0, 10, 'BONAFIDE CERTIFICATE', 0, 1, 'C');
        $this->Ln(10);

        // Set font for the body text (18px)
        $this->SetFont('helvetica', '', 18);  // Increase font size to 18px

        // Add a border around the content
        $this->SetXY(10, 75);  // Position the start of the border (adjust as needed)
        $this->SetLineWidth(0.5);  // Set line width for the border
        $this->Rect(7, 10, 193, 270);  // Add rectangle border (adjust dimensions)

        // Set font color (black)
        $this->SetTextColor(0, 0, 0);
       
        $this->Cell(0, 10, '', 0, 1, 'C');
        // Generating the Bonafide text with dynamic data
        $this->MultiCell(0, 11, "This is certifying that Mr/Miss $name is a Bonafide Student of our Institute. "
            . "He/She is Studying in Course Diploma in $branch Engineering.\n"
            . "In this Academic year " . date("Y") . " class $year Year.\n"
            . "His/Hers Birth date: $dob. As per best of my knowledge, he/she bears a good character.", 100, 'L');

        $this->Cell(85, 20, "Enrollment no= $enrollment_id", 0, 1, 'C');
        
        // Add Principal's Signature image (pri.jpeg)
        $this->Image('pri.jpeg', 130, 174, 50, 25);  // Adjust the position and size of the signature
        $this->Cell(290, 70, 'PRINCIPAL', 10, 1, 'C');
    }
}

// Collect user input (example data, replace with real input from forms)
$name = isset($_POST['name']) ? $_POST['name'] : 'John Doe';
$enrollment_id = isset($_POST['enrollment_id']) ? $_POST['enrollment_id'] : '123456';
$branch = isset($_POST['branch']) ? $_POST['branch'] : 'Computer Science';
$year = isset($_POST['year']) ? $_POST['year'] : '2nd';
$dob = isset($_POST['dob']) ? $_POST['dob'] : '01-01-2000';

// Create PDF instance
$pdf = new PDF();

// Set document properties
$pdf->SetCreator('TCPDF');
$pdf->SetAuthor('College Name');
$pdf->SetTitle('Bonafide Certificate');

// Add a page
$pdf->AddPage();

// Add the body with dynamic data
$pdf->Body($name, $enrollment_id, $branch, $year, $dob);

// Output the PDF (you can also save it as a file with Output('filename.pdf'))
$pdf->Output();
?>
