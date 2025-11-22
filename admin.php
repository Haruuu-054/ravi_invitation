<?php
require_once 'config.php';

// Get all RSVPs
$stmt = $pdo->query("SELECT * FROM rsvps ORDER BY created_at DESC");
$rsvps = $stmt->fetchAll();

// Count statistics
$total = count($rsvps);
$attending = count(array_filter($rsvps, fn($r) => $r['attending'] == 1));
$not_attending = $total - $attending;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - RSVPs</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎈</text></svg>">
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;600;700&family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        :root {
            --sky-blue: #c8e4f2;
            --cloud-white: #f8fcff;
            --text-blue: #6b9cb5;
            --accent-yellow: #ffd88f;
            --soft-blue: #a8d8ea;
        }
        
        body {
            font-family: 'Quicksand', sans-serif;
            color: var(--text-blue);
            background: linear-gradient(180deg, #e8f4f8 0%, #ffffff 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        h1, h2, h3 {
            font-family: 'Caveat', cursive;
            font-weight: 700;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(248, 252, 255, 0.95));
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(107, 156, 181, 0.2);
            overflow: hidden;
            border: 3px solid rgba(200, 228, 242, 0.5);
        }
        
        .header {
            background: linear-gradient(135deg, #a8d8ea 0%, #c8e4f2 100%);
            color: white;
            padding: 40px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: "🎈";
            position: absolute;
            top: -20px;
            left: 10%;
            font-size: 80px;
            opacity: 0.1;
            animation: float 4s ease-in-out infinite;
        }
        
        .header::after {
            content: "✨";
            position: absolute;
            top: 20px;
            right: 15%;
            font-size: 60px;
            opacity: 0.15;
            animation: twinkle 3s ease-in-out infinite;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .header p {
            font-size: 1rem;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            50% { transform: translateY(-20px) translateX(10px); }
        }
        
        @keyframes twinkle {
            0%, 100% { opacity: 0.15; transform: scale(1); }
            50% { opacity: 0.3; transform: scale(1.2); }
        }
        
        .content {
            padding: 40px 24px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #a8d8ea 0%, #c8e4f2 100%);
            color: white;
            padding: 30px 24px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.4s ease;
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 25px rgba(168, 216, 234, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: all 0.4s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(168, 216, 234, 0.4);
        }
        
        .stat-card:hover::before {
            top: -20%;
            right: -20%;
        }
        
        .stat-card.attending {
            background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
        }
        
        .stat-card.not-attending {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
        
        .stat-number {
            font-family: 'Caveat', cursive;
            font-size: 56px;
            font-weight: 700;
            margin-bottom: 8px;
            display: block;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .stat-label {
            font-size: 15px;
            font-weight: 600;
            opacity: 0.95;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }
        
        .table-header h2 {
            font-size: 2rem;
            color: var(--text-blue);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .table-wrapper {
            overflow-x: auto;
            border-radius: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead tr {
            background: linear-gradient(135deg, rgba(200, 228, 242, 0.4), rgba(168, 216, 234, 0.3));
            border-bottom: 3px solid rgba(168, 216, 234, 0.5);
        }
        
        th {
            padding: 18px 16px;
            text-align: left;
            font-weight: 700;
            color: var(--text-blue);
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-family: 'Quicksand', sans-serif;
        }
        
        td {
            padding: 18px 16px;
            border-bottom: 1px solid rgba(200, 228, 242, 0.4);
            color: var(--text-blue);
            font-size: 15px;
        }
        
        tbody tr {
            transition: all 0.3s ease;
            background: rgba(248, 252, 255, 0.5);
        }
        
        tbody tr:hover {
            background: linear-gradient(135deg, rgba(168, 216, 234, 0.1), rgba(200, 228, 242, 0.1));
            box-shadow: inset 0 0 10px rgba(168, 216, 234, 0.1);
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        .name-cell {
            font-weight: 700;
            color: var(--text-blue);
            font-family: 'Caveat', cursive;
            font-size: 1.1rem;
        }
        
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            width: fit-content;
            font-family: 'Quicksand', sans-serif;
        }
        
        .badge-attending {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            box-shadow: 0 4px 12px rgba(84, 153, 84, 0.15);
        }
        
        .badge-not-attending {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.15);
        }
        
        .date-cell {
            color: rgba(107, 156, 181, 0.8);
            font-size: 14px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 24px;
        }
        
        .empty-icon {
            font-size: 64px;
            margin-bottom: 16px;
        }
        
        .empty-text {
            color: rgba(107, 156, 181, 0.6);
            font-size: 18px;
            font-family: 'Caveat', cursive;
        }
        
        .footer {
            background: linear-gradient(135deg, rgba(168, 216, 234, 0.2), rgba(200, 228, 242, 0.2));
            padding: 24px;
            text-align: center;
            color: var(--text-blue);
            font-size: 14px;
            border-top: 2px solid rgba(200, 228, 242, 0.4);
        }
        
        @media (max-width: 768px) {
            .header {
                padding: 30px 16px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .content {
                padding: 30px 16px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            
            .stat-number {
                font-size: 42px;
            }
            
            .table-header h2 {
                font-size: 1.5rem;
            }
            
            th, td {
                padding: 14px 10px;
                font-size: 14px;
            }
            
            .name-cell {
                font-size: 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .container {
                border-radius: 20px;
            }
            
            .header {
                padding: 24px 12px;
            }
            
            .header h1 {
                font-size: 1.5rem;
            }
            
            .header p {
                font-size: 0.9rem;
            }
            
            .content {
                padding: 20px 12px;
            }
            
            .stats-grid {
                gap: 12px;
            }
            
            .stat-card {
                padding: 20px 16px;
            }
            
            .stat-number {
                font-size: 36px;
            }
            
            .stat-label {
                font-size: 13px;
            }
            
            .table-header h2 {
                font-size: 1.2rem;
            }
            
            th, td {
                padding: 12px 8px;
                font-size: 12px;
            }
            
            .name-cell {
                font-size: 0.9rem;
            }
            
            .badge {
                padding: 6px 12px;
                font-size: 12px;
            }
            
            .empty-state {
                padding: 40px 16px;
            }
            
            .empty-icon {
                font-size: 48px;
            }
            
            .empty-text {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎈 RSVP Management</h1>
            <p>Ravi's Birthday & Christening</p>
        </div>
        
        <div class="content">
            <div class="stats-grid">
                <div class="stat-card">
                    <span class="stat-number"><?= $total ?></span>
                    <span class="stat-label">Total Responses</span>
                </div>
                <div class="stat-card attending">
                    <span class="stat-number"><?= $attending ?></span>
                    <span class="stat-label">Attending</span>
                </div>
                <div class="stat-card not-attending">
                    <span class="stat-number"><?= $not_attending ?></span>
                    <span class="stat-label">Not Attending</span>
                </div>
            </div>
            
            <div class="table-header">
                <h2>💌 Recent RSVPs</h2>
            </div>
            
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Date Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rsvps)): ?>
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <div class="empty-icon">📬</div>
                                    <div class="empty-text">No RSVPs yet. Check back soon!</div>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($rsvps as $rsvp): ?>
                            <tr>
                                <td class="name-cell"><?= htmlspecialchars($rsvp['name']) ?></td>
                                <td>
                                    <span class="badge badge-<?= $rsvp['attending'] ? 'attending' : 'not-attending' ?>">
                                        <?= $rsvp['attending'] ? '✓ Attending' : '✗ Not Attending' ?>
                                    </span>
                                </td>
                                <td class="date-cell"><?= date('M d, Y - h:i A', strtotime($rsvp['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="footer">
            <i class="fas fa-info-circle"></i> Last updated: <?= date('M d, Y - h:i A') ?>
        </div>
    </div>
</body>
</html>