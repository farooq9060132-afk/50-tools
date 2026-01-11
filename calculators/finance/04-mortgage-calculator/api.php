<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Function to calculate mortgage
function calculateMortgage($homePrice, $downPaymentPercent, $interestRate, $loanTerm, $propertyTax, $homeInsurance, $pmiInsurance, $hoaFee, $otherCosts, $extraPayment, $taxIncrease, $insuranceIncrease, $biWeekly = false) {
    $downPaymentAmount = $homePrice * ($downPaymentPercent / 100);
    $loanAmount = $homePrice - $downPaymentAmount;
    
    $monthlyRate = $interestRate / 100 / 12;
    $totalPayments = $loanTerm * 12;
    
    if ($monthlyRate > 0) {
        $monthlyPayment = $loanAmount * ($monthlyRate * pow(1 + $monthlyRate, $totalPayments)) / (pow(1 + $monthlyRate, $totalPayments) - 1);
    } else {
        $monthlyPayment = $loanAmount / $totalPayments;
    }
    
    $propertyTaxMonthly = $propertyTax / 12;
    $homeInsuranceMonthly = $homeInsurance / 12;
    $pmiInsuranceMonthly = $pmiInsurance / 12;
    $otherCostsMonthly = $otherCosts / 12;
    
    $totalMonthlyPayment = $monthlyPayment + $propertyTaxMonthly + $homeInsuranceMonthly + $pmiInsuranceMonthly + $hoaFee + $otherCostsMonthly + $extraPayment;
    
    $totalPaymentsAmount = $monthlyPayment * $totalPayments;
    $totalInterest = $totalPaymentsAmount - $loanAmount;
    
    $result = [
        'loanAmount' => $loanAmount,
        'monthlyPayment' => $monthlyPayment,
        'propertyTaxMonthly' => $propertyTaxMonthly,
        'homeInsuranceMonthly' => $homeInsuranceMonthly,
        'pmiInsuranceMonthly' => $pmiInsuranceMonthly,
        'otherCostsMonthly' => $otherCostsMonthly,
        'hoaFee' => $hoaFee,
        'extraPayment' => $extraPayment,
        'totalMonthlyPayment' => $totalMonthlyPayment,
        'totalPaymentsAmount' => $totalPaymentsAmount,
        'totalInterest' => $totalInterest,
        'downPayment' => $downPaymentAmount,
        'biWeekly' => $biWeekly
    ];
    
    // If bi-weekly is selected, recalculate
    if ($biWeekly) {
        $biWeeklyRate = $interestRate / 100 / 26;
        $biWeeklyPayment = $monthlyPayment / 2;
        $biWeeklyTotalPayments = $loanTerm * 26;
        
        // Simulate bi-weekly payments
        $balance = $loanAmount;
        $paymentsCount = 0;
        $totalInterestPaid = 0;
        
        while ($balance > 0 && $paymentsCount < $biWeeklyTotalPayments) {
            $interestPayment = $balance * $biWeeklyRate;
            $principalPayment = $biWeeklyPayment - $interestPayment;
            
            if ($principalPayment > $balance) {
                $principalPayment = $balance;
            }
            
            $balance -= $principalPayment;
            $totalInterestPaid += $interestPayment;
            $paymentsCount++;
            
            if ($balance <= 0) {
                break;
            }
        }
        
        $result['biWeeklyPayment'] = $biWeeklyPayment;
        $result['biWeeklyTotalPayments'] = $paymentsCount;
        $result['biWeeklyTotalInterest'] = $totalInterestPaid;
        $result['biWeeklyPayoffYears'] = ceil($paymentsCount / 26);
    }
    
    return $result;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $homePrice = isset($input['homePrice']) ? floatval($input['homePrice']) : 400000;
    $downPaymentPercent = isset($input['downPaymentPercent']) ? floatval($input['downPaymentPercent']) : 20;
    $interestRate = isset($input['interestRate']) ? floatval($input['interestRate']) : 6.183;
    $loanTerm = isset($input['loanTerm']) ? intval($input['loanTerm']) : 30;
    $propertyTax = isset($input['propertyTax']) ? floatval($input['propertyTax']) : 4800;
    $homeInsurance = isset($input['homeInsurance']) ? floatval($input['homeInsurance']) : 1200;
    $pmiInsurance = isset($input['pmiInsurance']) ? floatval($input['pmiInsurance']) : 0;
    $hoaFee = isset($input['hoaFee']) ? floatval($input['hoaFee']) : 0;
    $otherCosts = isset($input['otherCosts']) ? floatval($input['otherCosts']) : 0;
    $extraPayment = isset($input['extraPayment']) ? floatval($input['extraPayment']) : 0;
    $taxIncrease = isset($input['taxIncrease']) ? floatval($input['taxIncrease']) : 2;
    $insuranceIncrease = isset($input['insuranceIncrease']) ? floatval($input['insuranceIncrease']) : 2;
    $biWeekly = isset($input['biWeekly']) ? boolval($input['biWeekly']) : false;
    
    $result = calculateMortgage(
        $homePrice,
        $downPaymentPercent,
        $interestRate,
        $loanTerm,
        $propertyTax,
        $homeInsurance,
        $pmiInsurance,
        $hoaFee,
        $otherCosts,
        $extraPayment,
        $taxIncrease,
        $insuranceIncrease,
        $biWeekly
    );
    
    echo json_encode([
        'success' => true,
        'data' => $result
    ]);
} else {
    // Handle GET request with query parameters
    $homePrice = isset($_GET['homePrice']) ? floatval($_GET['homePrice']) : 400000;
    $downPaymentPercent = isset($_GET['downPaymentPercent']) ? floatval($_GET['downPaymentPercent']) : 20;
    $interestRate = isset($_GET['interestRate']) ? floatval($_GET['interestRate']) : 6.183;
    $loanTerm = isset($_GET['loanTerm']) ? intval($_GET['loanTerm']) : 30;
    $propertyTax = isset($_GET['propertyTax']) ? floatval($_GET['propertyTax']) : 4800;
    $homeInsurance = isset($_GET['homeInsurance']) ? floatval($_GET['homeInsurance']) : 1200;
    $pmiInsurance = isset($_GET['pmiInsurance']) ? floatval($_GET['pmiInsurance']) : 0;
    $hoaFee = isset($_GET['hoaFee']) ? floatval($_GET['hoaFee']) : 0;
    $otherCosts = isset($_GET['otherCosts']) ? floatval($_GET['otherCosts']) : 0;
    $extraPayment = isset($_GET['extraPayment']) ? floatval($_GET['extraPayment']) : 0;
    $taxIncrease = isset($_GET['taxIncrease']) ? floatval($_GET['taxIncrease']) : 2;
    $insuranceIncrease = isset($_GET['insuranceIncrease']) ? floatval($_GET['insuranceIncrease']) : 2;
    $biWeekly = isset($_GET['biWeekly']) ? boolval($_GET['biWeekly']) : false;
    
    $result = calculateMortgage(
        $homePrice,
        $downPaymentPercent,
        $interestRate,
        $loanTerm,
        $propertyTax,
        $homeInsurance,
        $pmiInsurance,
        $hoaFee,
        $otherCosts,
        $extraPayment,
        $taxIncrease,
        $insuranceIncrease,
        $biWeekly
    );
    
    echo json_encode([
        'success' => true,
        'data' => $result
    ]);
}
?>