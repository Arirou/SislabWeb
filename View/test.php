<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Degré d'acquisition</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        .slider-container {
            margin-bottom: 50px;
            max-width: 400px; /* réduit la longueur du curseur */
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 22px; /* texte plus grand */
            margin-bottom: 10px;
        }

        .range-value {
            text-align: center;
            font-size: 28px; /* valeur plus grosse */
            margin-bottom: 5px;
            color: orange;
        }

        .range-labels {
            display: flex;
            justify-content: space-between;
            font-size: 20px; /* labels plus gros */
            margin-top: 5px;
        }

        input[type=range] {
            -webkit-appearance: none;
            width: 100%;
            height: 18px;
            background: transparent;
        }

        input[type=range]::-webkit-slider-runnable-track {
            height: 18px;
            background: orange;
            border-radius: 10px;
        }

        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none;
            height: 28px;
            width: 28px;
            border-radius: 50%;
            background: #ddd;
            border: 2px solid #aaa;
            margin-top: -5px;
        }

        input[type=range]::-moz-range-track {
            height: 18px;
            background: orange;
            border-radius: 10px;
        }

        input[type=range]::-moz-range-thumb {
            height: 28px;
            width: 28px;
            border-radius: 50%;
            background: #ddd;
            border: 2px solid #aaa;
        }
    </style>
</head>
<body>

<h2 style="font-size: 26px;">Degré d'acquisition</h2>

<div class="slider-container">
    <label for="slider-s5">Au s5:</label>
    <div class="range-value" id="value-s5">5</div>
    <input type="range" id="slider-s5" min="1" max="10" value="5" oninput="updateValue('s5')">
    <div class="range-labels">
        <span>non acquise</span>
        <span>acquise</span>
    </div>
</div>

<div class="slider-container">
    <label for="slider-s6">Au s6:</label>
    <div class="range-value" id="value-s6">5</div>
    <input type="range" id="slider-s6" min="1" max="10" value="5" oninput="updateValue('s6')">
    <div class="range-labels">
        <span>non acquise</span>
        <span>acquise</span>
    </div>
</div>

<script>
    function updateValue(id) {
        const slider = document.getElementById('slider-' + id);
        const display = document.getElementById('value-' + id);
        display.textContent = slider.value;
    }
</script>

</body>
</html>
