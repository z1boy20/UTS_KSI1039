<?php
session_start();

function prosesEnkripsi($teks)
{
  $shift = "";

  for ($i = 0; $i < strlen($teks); $i++) {
    $shift .= chr(ord($teks[$i]) + 3);
  }

  $cipher = strrev($shift);

  return [
    'asli' => $teks,
    'shift' => $shift,
    'cipher' => $cipher
  ];
}
  
function prosesDekripsi($cipher)
{
  $reverse = strrev($cipher);

  $plain = "";

  for ($i = 0; $i < strlen($reverse); $i++) {
    $plain .= chr(ord($reverse[$i]) - 3);
  }

  return [
    'cipher' => $cipher,
    'reverse' => $reverse,
    'plain' => $plain
  ];
}

$hasil = "";
$proses = "";
$detail = [];

if (isset($_POST['encrypt'])) {

  $_SESSION['teks_asli'] = $_POST['teks'];

  $detail = prosesEnkripsi($_POST['teks']);

  $hasil = $detail['cipher'];

  $proses = "HASIL ENKRIPSI";
}

if (isset($_POST['decrypt'])) {

  $detail = prosesDekripsi($_POST['teks']);

  $hasil = $detail['plain'];

  $proses = "HASIL DEKRIPSI";
}

if (isset($_POST['restore'])) {

  $hasil = $_SESSION['teks_asli'] ?? '';

  $proses = "TEKS ASLI BERHASIL DIKEMBALIKAN";
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aziz_Fauzi20</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;

      background:
        linear-gradient(135deg,
          #041c32,
          #04293a,
          #064663);
    }

    .container {
      width: 100%;
      max-width: 900px;
    }

    .card {

      background: rgba(255, 255, 255, .12);

      backdrop-filter: blur(18px);

      border: 1px solid rgba(255, 255, 255, .2);

      border-radius: 25px;

      padding: 35px;

      color: white;

      box-shadow: 0 20px 40px rgba(0, 0, 0, .35);
    }

    h1 {
      text-align: center;
      margin-bottom: 10px;
    }

    .subtitle {
      text-align: center;
      color: #cbd5e1;
      margin-bottom: 30px;
    }

    label {
      display: block;
      margin-bottom: 10px;
      font-weight: bold;
    }

    textarea {
      width: 100%;
      min-height: 140px;

      border: none;
      outline: none;

      border-radius: 15px;

      padding: 15px;

      resize: none;

      font-size: 16px;
    }

    .btn-group {
      display: flex;
      gap: 15px;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    button {
      flex: 1;
      min-width: 180px;

      border: none;

      padding: 15px;

      border-radius: 12px;

      cursor: pointer;

      color: white;

      font-size: 15px;
      font-weight: bold;

      transition: .3s;
    }

    button:hover {
      transform: translateY(-3px);
    }

    .encrypt {
      background: #22c55e;
    }

    .decrypt {
      background: #3b82f6;
    }

    .restore {
      background: #f59e0b;
    }

    .result {

      margin-top: 25px;

      background: rgba(255, 255, 255, .15);

      border-radius: 15px;

      padding: 20px;
    }

    .result h3 {
      margin-bottom: 15px;
    }

    .result p {
      margin: 10px 0;
      line-height: 1.8;
    }

    hr {
      border: none;
      height: 1px;
      background: rgba(255, 255, 255, .25);
      margin: 15px 0;
    }

    .badge {

      display: inline-block;

      background: #38bdf8;

      padding: 8px 14px;

      border-radius: 20px;

      margin-bottom: 15px;
    }

    .highlight{
    color:#facc15;
    font-size:24px;
    font-weight:bold;
    }

    .footer {
      text-align: center;
      margin-top: 20px;
      color: #cbd5e1;
    }

    @media(max-width:768px) {

      .info-grid {
        grid-template-columns: 1fr;
      }

      button {
        width: 100%;
      }
    }
  </style>

</head>

<body>

  <div class="container">

    <div class="card">

      <h1>CRYPTOGRAPHY</h1>

      <p class="subtitle">
        Algoritma Kriptografi Sederhana - Shift + Reverse
      </p>

      <form method="POST">

        <label>Masukkan Teks</label>

        <textarea name="teks" placeholder="Masukkan plaintext atau ciphertext..."
          required><?php echo isset($_POST['teks']) ? htmlspecialchars($_POST['teks']) : ''; ?></textarea>

        <div class="btn-group">

          <button type="submit" name="encrypt" class="encrypt">
            Enkripsi
          </button>

          <button type="submit" name="decrypt" class="decrypt">
            Dekripsi
          </button>

          <button type="submit" name="restore" class="restore">
            Kembalikan Teks Asli
          </button>

        </div>

      </form>

      <?php if ($hasil != "") { ?>

        <div class="result">

          <span class="badge">
            <?php echo $proses; ?>
          </span>

          <?php if (isset($_POST['encrypt'])) { ?>

            <p><b>Teks Asli :</b>
              <span class="highlight">
                <?php echo htmlspecialchars($detail['asli']); ?>
              </span>
            </p>

            <p><b>Shift +3 :</b>
              <?php echo htmlspecialchars($detail['shift']); ?>
            </p>

            <p><b>Reverse Text :</b>
              <?php echo htmlspecialchars($detail['cipher']); ?>
            </p>

            <hr>

            <p><b>Ciphertext :</b>
              <span class="highlight">
                <?php echo htmlspecialchars($detail['cipher']); ?>
              </span>
            </p>

          <?php } ?>

          <?php if (isset($_POST['decrypt'])) { ?>

            <p><b>Ciphertext :</b>
              <?php echo htmlspecialchars($detail['cipher']); ?>
            </p>

            <p><b>Reverse Text :</b>
              <?php echo htmlspecialchars($detail['reverse']); ?>
            </p>

            <p><b>Shift -3 :</b>
              <?php echo htmlspecialchars($detail['plain']); ?>
            </p>

            <hr>

            <p><b>Plaintext :</b>
              <span class="highlight">
                <?php echo htmlspecialchars($detail['plain']); ?>
              </span>
            </p>

          <?php } ?>

          <?php if (isset($_POST['restore'])) { ?>

            <p>
              <b>Teks Awal Yang Disimpan :</b>
            </p>

            <hr>

            <p class="highlight">
              <?php echo htmlspecialchars($hasil); ?>
            </p>

          <?php } ?>

        </div>

      <?php } ?>

      <div class="footer">
        UTS Kriptografi • by Aziz Chiper © 2026
      </div>

    </div>

  </div>

</body>

</html>