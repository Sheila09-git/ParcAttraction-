<?php

session_start();

require "db.php";

if (!isset($_GET["id"])) {

    die("Réservation introuvable.");
}

$id = $_GET["id"];

$sql = "SELECT

reservation.*,

attraction.nom

FROM reservation

JOIN attraction

ON reservation.attraction_id = attraction.id

WHERE reservation.id = ?

";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$reservation = $stmt->fetch(PDO::FETCH_ASSOC);
if ($reservation["utilisateur_id"] != $_SESSION["id"]) {

    die("Cette réservation ne vous appartient pas.");
}

if (!$reservation) {

    die("Réservation introuvable.");
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    $signature = $_POST["signature"];


    if (empty($signature)) {

        die("Aucune signature.");
    }


    $signature = str_replace(
        "data:image/png;base64,",
        "",
        $signature
    );


    $signature = base64_decode($signature);


    $nomFichier = "signature_" . $id . ".png";


    file_put_contents(
        "uploads/signatures/" . $nomFichier,
        $signature
    );


    $sql = "UPDATE reservation

    SET

    signature = ?,

    signature_confirmee = 1

    WHERE id = ?

    ";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([

        $nomFichier,

        $id

    ]);
    header("Location: index.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signature</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="styleins.css">
</head>

<body>
    <main>
        <div class="container mt-5">

            <h2>

                Confirmer votre réservation

            </h2>

            <p>

                Attraction :

                <strong>

                    <?= htmlspecialchars($reservation["nom"]) ?>

                </strong>

            </p>

            <p>

                Date :

                <?= $reservation["date_reservation"] ?>

            </p>

        </div>
        <div class="card mt-4">

            <div class="card-body">

                <h5>

                    Signature du visiteur

                </h5>

                <canvas
                    id="signature"
                    width="600"
                    height="250"
                    style="border:2px solid #000;border-radius:8px;touch-action:none;">

                </canvas>

                <br><br>

                <button
                    type="button"
                    id="effacer"
                    class="btn btn-secondary">

                    Effacer

                </button>
                <form method="POST">

                    <input
                        type="hidden"
                        name="signature"
                        id="signatureInput">

                    <button
                        type="submit"
                        class="btn btn-success mt-3">

                        Confirmer ma réservation

                    </button>

                </form>

            </div>

        </div>
    </main>
    <script>
        const canvas = document.getElementById("signature");
        const ctx = canvas.getContext("2d");

        let dessine = false;
        let signatureExiste = false;
        ctx.lineWidth = 2;
        ctx.lineCap = "round";
        ctx.strokeStyle = "black";

        canvas.addEventListener("mousedown", debut);
        canvas.addEventListener("mousemove", dessiner);
        canvas.addEventListener("mouseup", fin);
        canvas.addEventListener("mouseleave", fin);

        canvas.addEventListener("touchstart", debutTouch);
        canvas.addEventListener("touchmove", dessinerTouch);
        canvas.addEventListener("touchend", fin);

        function debut(e) {

            dessine = true;

            ctx.beginPath();

            ctx.moveTo(e.offsetX, e.offsetY);

        }

        function dessiner(e) {

            if (!dessine) {

                return;

            }

            ctx.lineTo(e.offsetX, e.offsetY);

            ctx.stroke();

            signatureExiste = true;

        }

        function fin() {

            dessine = false;

        }

        function debutTouch(e) {

            e.preventDefault();

            dessine = true;

            const rect = canvas.getBoundingClientRect();

            const x = e.touches[0].clientX - rect.left;

            const y = e.touches[0].clientY - rect.top;

            ctx.beginPath();

            ctx.moveTo(x, y);

        }

        function dessinerTouch(e) {

            if (!dessine) {

                return;

            }

            e.preventDefault();

            const rect = canvas.getBoundingClientRect();

            const x = e.touches[0].clientX - rect.left;

            const y = e.touches[0].clientY - rect.top;

            ctx.lineTo(x, y);

            ctx.stroke();

            signatureExiste = true;

        }

        document.getElementById("effacer").addEventListener("click", function() {

            ctx.clearRect(0, 0, canvas.width, canvas.height);
            signatureExiste = false;
        });
        document.querySelector("form").addEventListener("submit", function(e) {


            if (!signatureExiste) {

                e.preventDefault();

                alert("Veuillez signer avant de confirmer votre réservation.");

                return;

            }


            document.getElementById("signatureInput").value = canvas.toDataURL();


        });
    </script>
</body>

</html>