<?php
session_start();
require_once 'includes/db.php';
include 'includes/header.php';

// Získání ID z URL
if (!isset($_GET['id'])) {
    header("Location: procesory.php");
    exit;
}

$id = intval($_GET['id']);

// Načtení dat o procesoru
$stmt = $conn->prepare("SELECT * FROM processors WHERE id = ?");
$stmt->execute([$id]);
$cpu = $stmt->fetch();

// Pokud procesor neexistuje
if (!$cpu) {
    echo "<div class='container'><div class='alert alert-danger'>Procesor nenalezen.</div></div>";
    include 'includes/footer.php';
    exit;
}

// Bezpečné načtení obrázku (kdyby náhodou)
$imgName = $cpu['image'] ?? null;
$imgPath = "images/" . htmlspecialchars((string)$imgName);
?>

<div class="container" style="margin-top: 4rem;">
    
    <a href="procesory.php" style="color: var(--text-muted); text-decoration: none; margin-bottom: 1rem; display: inline-block;">
        <i class="fas fa-arrow-left"></i> Zpět do katalogu
    </a>

    <div class="product-detail-card">
        
        <div class="detail-header">
            <div class="detail-image">
                <?php if ($imgName && file_exists($imgPath)): ?>
                    <img src="<?php echo $imgPath; ?>" alt="<?php echo htmlspecialchars($cpu['name']); ?>">
                <?php else: ?>
                    <i class="fas fa-microchip"></i>
                <?php endif; ?>
            </div>
            
            <div class="detail-info">
                <span class="brand-badge <?php echo ($cpu['brand'] == 'Intel') ? 'brand-intel' : 'brand-amd'; ?>" style="position:static; display:inline-block; margin-bottom:10px;">
                    <?php echo htmlspecialchars($cpu['brand']); ?>
                </span>
                <h1><?php echo htmlspecialchars($cpu['name']); ?></h1>
                <p style="color: var(--text-muted); font-size: 1.1rem;">
                    Výkonný procesor pro socket <strong><?php echo htmlspecialchars($cpu['socket']); ?></strong>
                </p>
                
                <div class="detail-price">
                    <?php echo number_format($cpu['price'], 0, ',', ' '); ?> Kč
                </div>

                <div class="detail-actions">
                    <?php 
                        $compare_ids = isset($_SESSION['compare_ids']) ? $_SESSION['compare_ids'] : [];
                        $is_selected = in_array($cpu['id'], $compare_ids); 
                    ?>
                    <a href="add_compare.php?id=<?php echo $cpu['id']; ?>" class="cta-button" style="padding: 0.8rem 2rem;">
                        <i class="<?php echo $is_selected ? 'fas fa-check' : 'fas fa-balance-scale'; ?>"></i> 
                        <?php echo $is_selected ? 'Vybráno k porovnání' : 'Porovnat'; ?>
                    </a>
                </div>
            </div>
        </div>

        <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 2rem 0;">

        <h2 style="margin-bottom: 1.5rem;">Technické parametry</h2>
        <div class="specs-grid">
            
            <div class="spec-item">
                <span class="spec-label">Počet jader</span>
                <span class="spec-value"><?php echo $cpu['cores']; ?></span>
            </div>
            <div class="spec-item">
                <span class="spec-label">Počet vláken</span>
                <span class="spec-value"><?php echo $cpu['threads']; ?></span>
            </div>
            <div class="spec-item">
                <span class="spec-label">Základní frekvence</span>
                <span class="spec-value"><?php echo number_format($cpu['frequency_base'], 2); ?> GHz</span>
            </div>
            <div class="spec-item">
                <span class="spec-label">Turbo frekvence</span>
                <span class="spec-value" style="color: var(--primary-color); font-weight:bold;"><?php echo number_format($cpu['frequency_boost'], 2); ?> GHz</span>
            </div>
            <div class="spec-item">
                <span class="spec-label">L3 Cache</span>
                <span class="spec-value"><?php echo $cpu['l3_cache']; ?> MB</span>
            </div>
            <div class="spec-item">
                <span class="spec-label">TDP (Spotřeba)</span>
                <span class="spec-value"><?php echo $cpu['tdp']; ?> W</span>
            </div>
            <div class="spec-item">
                <span class="spec-label">Výrobní proces</span>
                <span class="spec-value"><?php echo $cpu['lithography'] ? $cpu['lithography'] . ' nm' : 'Neznámý'; ?></span>
            </div>
            <div class="spec-item">
                <span class="spec-label">Typ pamětí</span>
                <span class="spec-value"><?php echo htmlspecialchars($cpu['memory_type']); ?></span>
            </div>
            <div class="spec-item">
                <span class="spec-label">Integrovaná grafika</span>
                <span class="spec-value"><?php echo $cpu['igpu'] ? htmlspecialchars($cpu['igpu']) : 'Ne'; ?></span>
            </div>
            <div class="spec-item">
                <span class="spec-label">PassMark (Single)</span>
                <span class="spec-value"><?php echo number_format($cpu['score_single'], 0, ',', ' '); ?> pts</span>
            </div>
             <div class="spec-item">
                <span class="spec-label">PassMark (Multi)</span>
                <span class="spec-value"><?php echo number_format($cpu['score_multi'], 0, ',', ' '); ?> pts</span>
            </div>

        </div>

    </div>
    
    <div style="margin-top: 2rem; padding: 2rem; background: var(--card-bg); border-radius: 15px; border: 1px solid rgba(255,255,255,0.05);">
        <h3>Uživatelské recenze</h3>
        <p style="color: var(--text-muted);">Zatím zde nejsou žádné recenze. Buďte první!</p>
    </div>

</div>

<?php include 'includes/footer.php'; ?>