<?php

$grossPay = 0;
$bonus = 0;
$taxDeduction = 0;
$netPay = 0;

function calculateBonus($sales)
{
    if ($sales > 25000) {
        return $sales * 0.10;
    } elseif ($sales > 10000) {
        return $sales * 0.05;
    } else {
        return 0;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $salary = isset($_POST["salary"]) ? (float) $_POST["salary"] : 0;
    $sales = isset($_POST["sales"]) ? (float) $_POST["sales"] : 0;
    $taxRate = isset($_POST["tax_rate"]) ? (float) $_POST["tax_rate"] : 0;

    // Calculate bonus based on sales
    $bonus = calculateBonus($sales);

    // Gross pay = salary + bonus
    $grossPay = $salary + $bonus;

    // Calculate tax deduction
    $taxDeduction = $grossPay * ($taxRate / 100);

    // Calculate final net pay
    $netPay = $grossPay - $taxDeduction;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dynamic Payroll Calculator</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="text-center mb-4">
        <h1>Dynamic Payroll & Commission Calculator</h1>
        <p class="text-muted">
            Calculate monthly salary, performance bonus, tax and net payout.
        </p>
    </div>

    <div class="row g-4">

        <!-- Form -->
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-4">Payroll Details</h4>

                    <form method="POST" action="">

                        <div class="mb-3">
                            <label for="salary" class="form-label">
                                Base Salary ($)
                            </label>

                            <input
                                type="text"
                                class="form-control number-input"
                                id="salary"
                                name="salary"
                                placeholder="Enter base salary"
                                inputmode="decimal"
                                required
                                value="<?php echo isset($_POST['salary']) ? htmlspecialchars($_POST['salary']) : ''; ?>"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="sales" class="form-label">
                                Total Sales Amount ($)
                            </label>

                            <input
                                type="text"
                                class="form-control number-input"
                                id="sales"
                                name="sales"
                                placeholder="Enter total sales"
                                inputmode="decimal"
                                required
                                value="<?php echo isset($_POST['sales']) ? htmlspecialchars($_POST['sales']) : ''; ?>"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="tax_rate" class="form-label">
                                Tax Rate (%)
                            </label>

                            <input
                                type="text"
                                class="form-control number-input"
                                id="tax_rate"
                                name="tax_rate"
                                placeholder="Enter tax percentage"
                                inputmode="decimal"
                                required
                                value="<?php echo isset($_POST['tax_rate']) ? htmlspecialchars($_POST['tax_rate']) : ''; ?>"
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Calculate Payroll
                        </button>

                    </form>

                </div>
            </div>

        </div>

        <!-- Results -->
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="mb-4">Payroll Breakdown</h4>

                    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Base Salary</span>
                            <strong>
                                $<?php echo number_format($salary, 2); ?>
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Bonus</span>
                            <strong class="text-success">
                                $<?php echo number_format($bonus, 2); ?>
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Gross Pay</span>
                            <strong>
                                $<?php echo number_format($grossPay, 2); ?>
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Tax Deduction</span>
                            <strong class="text-danger">
                                -$<?php echo number_format($taxDeduction, 2); ?>
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Final Net Pay</span>
                            <strong class="text-primary fs-4">
                                $<?php echo number_format($netPay, 2); ?>
                            </strong>
                        </div>

                    <?php else: ?>

                        <div class="text-center text-muted py-5">
                            <p class="mb-0">
                                Enter payroll details and click
                                <strong>Calculate Payroll</strong>
                                to see the results.
                            </p>
                        </div>

                    <?php endif; ?>

                </div>
            </div>

        </div>

    </div>

</div>

<script>
document.querySelectorAll(".number-input").forEach(function(input) {

    input.addEventListener("input", function() {

        // Allow only numbers and one decimal point
        this.value = this.value
            .replace(/[^0-9.]/g, "")
            .replace(/(\..*)\./g, "$1");

    });

});
</script>

</body>
</html>