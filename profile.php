<?php

session_start();

require_once "config.php";


// Check whether user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$success = "";
$error = "";


// ==================================================
// UPDATE PROFILE
// ==================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form values
    $first_name = trim($_POST["first_name"] ?? "");
    $last_name = trim($_POST["last_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $emergency_contact_name =
        trim($_POST["emergency_contact_name"] ?? "");
    $emergency_contact_phone =
        trim($_POST["emergency_contact_phone"] ?? "");
    $bio = trim($_POST["bio"] ?? "");


    // Sanitize inputs
    $first_name = filter_var(
        $first_name,
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $last_name = filter_var(
        $last_name,
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $phone = filter_var(
        $phone,
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $emergency_contact_name = filter_var(
        $emergency_contact_name,
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $emergency_contact_phone = filter_var(
        $emergency_contact_phone,
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $bio = filter_var(
        $bio,
        FILTER_SANITIZE_SPECIAL_CHARS
    );


    // Phone validation
    if ($phone !== "" && !preg_match('/^\d+$/', $phone)) {

        $error = "Phone number must contain digits only.";
    }


    // Emergency phone validation
    if (
        $error === "" &&
        $emergency_contact_phone !== "" &&
        !preg_match('/^\d+$/', $emergency_contact_phone)
    ) {

        $error =
            "Emergency contact phone must contain digits only.";
    }


    // Required fields
    if (
        $error === "" &&
        ($first_name === "" || $last_name === "")
    ) {

        $error =
            "First name and last name are required.";
    }


    // Update database
    if ($error === "") {

        $sql = "UPDATE employees
                SET first_name = :first_name,
                    last_name = :last_name,
                    phone = :phone,
                    emergency_contact_name = :emergency_contact_name,
                    emergency_contact_phone = :emergency_contact_phone,
                    bio = :bio
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":first_name" => $first_name,
            ":last_name" => $last_name,
            ":phone" =>
                $phone !== "" ? $phone : null,
            ":emergency_contact_name" =>
                $emergency_contact_name !== ""
                    ? $emergency_contact_name
                    : null,
            ":emergency_contact_phone" =>
                $emergency_contact_phone !== ""
                    ? $emergency_contact_phone
                    : null,
            ":bio" =>
                $bio !== "" ? $bio : null,
            ":id" => $user_id
        ]);


        $success = "Profile updated successfully.";
    }
}


// ==================================================
// FETCH EMPLOYEE DATA
// ==================================================

$sql = "SELECT
            id,
            first_name,
            last_name,
            phone,
            emergency_contact_name,
            emergency_contact_phone,
            bio,
            updated_at
        FROM employees
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id" => $user_id
]);

$employee = $stmt->fetch();


if (!$employee) {
    die("Employee record not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Employee Profile</title>


    <!-- Bootstrap CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>


<body class="bg-light">


<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <!-- Card Header -->

                <div class="card-header bg-primary text-white">

                    <h3 class="mb-0">
                        Employee Profile Settings
                    </h3>

                </div>


                <div class="card-body">


                    <!-- Success Message -->

                    <?php if ($success): ?>

                        <div
                            class="alert alert-success alert-dismissible fade show"
                            role="alert"
                        >

                            <?= htmlspecialchars($success) ?>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close"
                            ></button>

                        </div>

                    <?php endif; ?>


                    <!-- Error Message -->

                    <?php if ($error): ?>

                        <div
                            class="alert alert-danger alert-dismissible fade show"
                            role="alert"
                        >

                            <?= htmlspecialchars($error) ?>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Close"
                            ></button>

                        </div>

                    <?php endif; ?>


                    <!-- Profile Form -->

                    <form method="POST" action="">


                        <!-- First Name -->

                        <div class="mb-3">

                            <label
                                for="first_name"
                                class="form-label"
                            >
                                First Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="first_name"
                                name="first_name"
                                maxlength="50"
                                required
                                value="<?= htmlspecialchars(
                                    $employee['first_name']
                                ) ?>"
                            >

                        </div>


                        <!-- Last Name -->

                        <div class="mb-3">

                            <label
                                for="last_name"
                                class="form-label"
                            >
                                Last Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="last_name"
                                name="last_name"
                                maxlength="50"
                                required
                                value="<?= htmlspecialchars(
                                    $employee['last_name']
                                ) ?>"
                            >

                        </div>


                        <!-- Phone -->

                        <div class="mb-3">

                            <label
                                for="phone"
                                class="form-label"
                            >
                                Phone
                            </label>

                            <input
                                type="text"
                                class="form-control phone-input"
                                id="phone"
                                name="phone"
                                maxlength="20"
                                inputmode="numeric"
                                value="<?= htmlspecialchars(
                                    $employee['phone'] ?? ''
                                ) ?>"
                            >

                            <div class="form-text">
                                Digits only.
                            </div>

                        </div>


                        <!-- Emergency Contact Name -->

                        <div class="mb-3">

                            <label
                                for="emergency_contact_name"
                                class="form-label"
                            >
                                Emergency Contact Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="emergency_contact_name"
                                name="emergency_contact_name"
                                maxlength="100"
                                value="<?= htmlspecialchars(
                                    $employee['emergency_contact_name'] ?? ''
                                ) ?>"
                            >

                        </div>


                        <!-- Emergency Contact Phone -->

                        <div class="mb-3">

                            <label
                                for="emergency_contact_phone"
                                class="form-label"
                            >
                                Emergency Contact Phone
                            </label>

                            <input
                                type="text"
                                class="form-control phone-input"
                                id="emergency_contact_phone"
                                name="emergency_contact_phone"
                                maxlength="20"
                                inputmode="numeric"
                                value="<?= htmlspecialchars(
                                    $employee['emergency_contact_phone'] ?? ''
                                ) ?>"
                            >

                            <div class="form-text">
                                Digits only.
                            </div>

                        </div>


                        <!-- Bio -->

                        <div class="mb-3">

                            <label
                                for="bio"
                                class="form-label"
                            >
                                Bio
                            </label>

                            <textarea
                                class="form-control"
                                id="bio"
                                name="bio"
                                rows="5"
                                maxlength="500"
                            ><?= htmlspecialchars(
                                $employee['bio'] ?? ''
                            ) ?></textarea>

                            <div class="text-muted mt-1">

                                Characters:
                                <span id="bioCounter">0</span>/500

                            </div>

                        </div>


                        <!-- Submit -->

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Update Profile
                        </button>


                        <a
                            href="logout.php"
                            class="btn btn-secondary"
                        >
                            Logout
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- Bootstrap JavaScript -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- jQuery -->

<script
    src="https://code.jquery.com/jquery-3.7.1.min.js">
</script>


<script>

$(document).ready(function () {


    // ==========================================
    // PHONE - DIGITS ONLY
    // ==========================================

    $(".phone-input").on("input", function () {

        let value = $(this).val();

        if (!/^\d*$/.test(value)) {

            $(this).val(
                value.replace(/\D/g, "")
            );

        }

    });


    // ==========================================
    // BIO CHARACTER COUNTER
    // ==========================================

    function updateBioCounter() {

        let length = $("#bio").val().length;

        $("#bioCounter").text(length);

    }


    // Run when page loads

    updateBioCounter();


    // Run whenever user types

    $("#bio").on("input", function () {

        updateBioCounter();

    });

});

</script>


</body>

</html>