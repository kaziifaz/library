<?php
session_start();

$subjects = [
    "communication" => [
        "title" => "Data Communication",
        "icon" => "📡",
        "desc" => "Study of data transfer, networking and communication systems."
    ],
    "arduino" => [
        "title" => "Arduino",
        "icon" => "🤖",
        "desc" => "Microcontroller programming and embedded system development."
    ],
    "rcc" => [
        "title" => "RCC Design",
        "icon" => "🏗️",
        "desc" => "Reinforced Concrete design for structural engineering."
    ],
    "water" => [
        "title" => "Water Resources Engineering",
        "icon" => "💧",
        "desc" => "Water supply, irrigation and hydraulic systems."
    ],
    "electrical" => [
        "title" => "Electrical Machines",
        "icon" => "⚡",
        "desc" => "Motors, generators and electrical systems."
    ],
    "thermo" => [
        "title" => "Thermodynamics",
        "icon" => "🔥",
        "desc" => "Heat and energy transfer systems."
    ],
    "fabric" => [
        "title" => "Fabrics Engineering",
        "icon" => "🧵",
        "desc" => "Textile materials and fabric production."
    ],
    "structure" => [
        "title" => "Structural Analysis",
        "icon" => "🏭",
        "desc" => "Analysis of structures and load systems."
    ],
    "bridge" => [
        "title" => "Bridge Design",
        "icon" => "🌉",
        "desc" => "Design and construction of bridges."
    ],
    "road" => [
        "title" => "Road Construction",
        "icon" => "🛣️",
        "desc" => "Highway and road development systems."
    ],
    "power" => [
        "title" => "Power Plant Engineering",
        "icon" => "⚡",
        "desc" => "Electricity generation and power systems."
    ],
    "circuit" => [
        "title" => "Circuit",
        "icon" => "🔌",
        "desc" => "Basic electrical and electronic circuits."
    ],
    "data_structure" => [
        "title" => "Data Structure",
        "icon" => "🧠",
        "desc" => "Organizing and storing data efficiently."
    ],
    "oil" => [
        "title" => "Oil and Lubricants",
        "icon" => "🛢️",
        "desc" => "Lubrication systems and oil technology."
    ],
    "motion" => [
        "title" => "Motion Graphics",
        "icon" => "🎞️",
        "desc" => "Animation and visual motion design."
    ],
    "graphics" => [
        "title" => "Graphics Design",
        "icon" => "🎨",
        "desc" => "Visual communication and design tools."
    ],
    "architecture" => [
        "title" => "Computer Architecture",
        "icon" => "💻",
        "desc" => "Design and structure of computer systems."
    ],
    "web" => [
        "title" => "Web Engineering",
        "icon" => "🌐",
        "desc" => "Web development and system design."
    ],
    "system" => [
        "title" => "System Analysis",
        "icon" => "📊",
        "desc" => "System design and analysis techniques."
    ],
    "python" => [
        "title" => "Python",
        "icon" => "🐍",
        "desc" => "Programming using Python language."
    ],
    "ruby" => [
        "title" => "Ruby",
        "icon" => "💎",
        "desc" => "Programming using Ruby language."
    ],
    "cpp" => [
        "title" => "C++",
        "icon" => "⚙️",
        "desc" => "Object-oriented programming with C++."
    ],
    "java" => [
        "title" => "Java",
        "icon" => "☕",
        "desc" => "Programming using Java language."
    ],
];

$key = $_GET['subject'] ?? null;
$data = $subjects[$key] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Details Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f5f5;">

<div class="container py-5">

<?php if ($data): ?>

    <div class="card p-5 text-center shadow">
        <div style="font-size:60px;">
            <?php echo $data['icon']; ?>
        </div>

        <h2 class="fw-bold mt-3">
            <?php echo $data['title']; ?>
        </h2>

        <p class="text-muted mt-2">
            <?php echo $data['desc']; ?>
        </p>

        <a href="javascript:history.back()" class="btn btn-primary mt-3">
            Back
        </a>
    </div>

<?php else: ?>

    <h3 class="text-center text-danger">No Subject Selected</h3>

<?php endif; ?>

</div>

</body>
</html>