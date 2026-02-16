<?php
// 1. ZÁKLADNÍ NASTAVENÍ A PŘIPOJENÍ
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'includes/db.php';
include 'includes/header.php';

// --- POMOCNÉ FUNKCE ---
// Funkce pro barvení buněk v tabulce (Winner/Loser)
function getClass($val1, $val2, $lowerIsBetter = false) {
    if ($val1 == $val2 || empty($val1) || empty($val2)) return ''; 
    if ($lowerIsBetter) return ($val1 < $val2) ? 'winner' : 'loser';
    return ($val1 > $val2) ? 'winner' : 'loser';
}

// --- A. LOGIKA STAVU (Máme vybráno pro porovnání?) ---
$compare_ids = isset($_SESSION['compare_ids']) ? $_SESSION['compare_ids'] : [];
$show_comparison = (count($compare_ids) >= 2); // True, pokud máme 2 procesory

// --- B. POKUD MÁME VYBRÁNO -> NAČTEME DATA PRO POROVNÁNÍ ---
$comp_cpu1 = null;
$comp_cpu2 = null;

if ($show_comparison) {
    // Načteme oba procesory pro tabulku
    $stmt = $conn->prepare("SELECT * FROM processors WHERE id = ?");
    
    $stmt->execute([$compare_ids[0]]);
    $comp_cpu1 = $stmt->fetch();
    
    $stmt->execute([$compare_ids[1]]);
    $comp_cpu2 = $stmt->fetch();
} else {
    // Pokud nemáme oba, načteme alespoň ten jeden (pro zobrazení ve VS baru)
    if(isset($compare_ids[0])) {
        $stmt = $conn->prepare("SELECT * FROM processors WHERE id = ?");
        $stmt->execute([$compare_ids[0]]);
        $comp_cpu1 = $stmt->fetch();
    }
}

// --- C. POKUD JSME V KATALOGU -> LOGIKA FILTROVÁNÍ A HLEDÁNÍ ---
$procesory = [];
$search_query = "";

if (!$show_comparison) {
    $where_clauses = []; 
    $params = [];        

    // 1. Textové vyhledávání (Search)
    if (isset($_GET['search']) && !empty($_GET['search'])) {
        $search_query = $_GET['search'];
        $where_clauses[] = "name LIKE ?";
        $params[] = "%" . $search_query . "%";
    }

    // 2. Filtry (Brand, Socket, Cena)
    if (isset($_GET['brand']) && is_array($_GET['brand'])) {
        $placeholders = implode(',', array_fill(0, count($_GET['brand']), '?'));
        $where_clauses[] = "brand IN ($placeholders)";
        foreach ($_GET['brand'] as $brand) $params[] = $brand;
    }
    if (isset($_GET['socket']) && is_array($_GET['socket'])) {
        $placeholders = implode(',', array_fill(0, count($_GET['socket']), '?'));
        $where_clauses[] = "socket IN ($placeholders)";
        foreach ($_GET['socket'] as $socket) $params[] = $socket;
    }
    
    $max_price = isset($_GET['price']) ? (int)$_GET['price'] : 30000; 
    if ($max_price < 30000) {
        $where_clauses[] = "price <= ?";
        $params[] = $max_price;
    }

    // 3. Sestavení a provedení SQL dotazu
    $sql = "SELECT * FROM processors";
    if (count($where_clauses) > 0) {
        $sql .= " WHERE " . implode(' AND ', $where_clauses);
    }
    $sql .= " ORDER BY price DESC";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $procesory = $stmt->fetchAll();
    } catch (PDOException $e) {
        $procesory = []; // V případě chyby prázdné pole
    }
}
?>

<?php if ($show_comparison && $comp_cpu1 && $comp_cpu2): ?>
    
    <div style="text-align:center; padding: 2rem;">
        <h1 style="margin-bottom: 1rem;">Výsledek porovnání</h1>
        <a href="clear_compare.php" class="cta-button" style="background: var(--card-bg); border: 1px solid white;">
            <i class="fas fa-arrow-left"></i> Zrušit a vybrat jiné
        </a>
    </div>

    <div class="compare-container">
        
        <div class="compare-header">
            <div class="product-preview" style="border-top: 3px solid #0071c5;">
                <div class="icon-box" style="color: #0071c5;">
                     <?php 
                        $imgName1 = $comp_cpu1['image'] ?? null;
                        $imgPath1 = "images/" . htmlspecialchars((string)$imgName1);
                     ?>
                     <?php if ($imgName1 && file_exists($imgPath1)): ?>
                        <img src="<?php echo $imgPath1; ?>" style="max-height:80px;">
                    <?php else: ?>
                        <i class="fas fa-microchip"></i>
                    <?php endif; ?>
                </div>
                <h2><?php echo htmlspecialchars($comp_cpu1['name']); ?></h2>
                <span class="price-tag"><?php echo number_format($comp_cpu1['price'], 0, ',', ' '); ?> Kč</span>
            </div>

            <div class="vs-badge">VS</div>

            <div class="product-preview" style="border-top: 3px solid #ed1c24;">
                <div class="icon-box" style="color: #ed1c24;">
                    <?php 
                        $imgName2 = $comp_cpu2['image'] ?? null;
                        $imgPath2 = "images/" . htmlspecialchars((string)$imgName2);
                     ?>
                    <?php if ($imgName2 && file_exists($imgPath2)): ?>
                        <img src="<?php echo $imgPath2; ?>" style="max-height:80px;">
                    <?php else: ?>
                        <i class="fas fa-microchip"></i>
                    <?php endif; ?>
                </div>
                <h2><?php echo htmlspecialchars($comp_cpu2['name']); ?></h2>
                <span class="price-tag"><?php echo number_format($comp_cpu2['price'], 0, ',', ' '); ?> Kč</span>
            </div>
        </div>

        <table class="compare-table">
            <tr><td><?php echo $comp_cpu1['brand']; ?></td><td class="label-col">Výrobce</td><td><?php echo $comp_cpu2['brand']; ?></td></tr>
            <tr><td><?php echo $comp_cpu1['socket']; ?></td><td class="label-col">Socket</td><td><?php echo $comp_cpu2['socket']; ?></td></tr>
            <tr><td class="<?php echo getClass($comp_cpu1['cores'], $comp_cpu2['cores']); ?>"><?php echo $comp_cpu1['cores']; ?></td><td class="label-col">Jádra</td><td class="<?php echo getClass($comp_cpu2['cores'], $comp_cpu1['cores']); ?>"><?php echo $comp_cpu2['cores']; ?></td></tr>
            <tr><td class="<?php echo getClass($comp_cpu1['threads'], $comp_cpu2['threads']); ?>"><?php echo $comp_cpu1['threads']; ?></td><td class="label-col">Vlákna</td><td class="<?php echo getClass($comp_cpu2['threads'], $comp_cpu1['threads']); ?>"><?php echo $comp_cpu2['threads']; ?></td></tr>
            <tr><td class="<?php echo getClass($comp_cpu1['frequency_boost'], $comp_cpu2['frequency_boost']); ?>"><?php echo number_format($comp_cpu1['frequency_boost'], 1); ?> GHz</td><td class="label-col">Turbo Takt</td><td class="<?php echo getClass($comp_cpu2['frequency_boost'], $comp_cpu1['frequency_boost']); ?>"><?php echo number_format($comp_cpu2['frequency_boost'], 1); ?> GHz</td></tr>
            <tr><td class="<?php echo getClass($comp_cpu1['l3_cache'], $comp_cpu2['l3_cache']); ?>"><?php echo $comp_cpu1['l3_cache']; ?> MB</td><td class="label-col">L3 Cache</td><td class="<?php echo getClass($comp_cpu2['l3_cache'], $comp_cpu1['l3_cache']); ?>"><?php echo $comp_cpu2['l3_cache']; ?> MB</td></tr>
            <tr><td class="<?php echo getClass($comp_cpu1['tdp'], $comp_cpu2['tdp'], true); ?>"><?php echo $comp_cpu1['tdp']; ?> W</td><td class="label-col">TDP</td><td class="<?php echo getClass($comp_cpu2['tdp'], $comp_cpu1['tdp'], true); ?>"><?php echo $comp_cpu2['tdp']; ?> W</td></tr>
            <tr><td class="<?php echo getClass($comp_cpu1['score_multi'], $comp_cpu2['score_multi']); ?>"><?php echo number_format($comp_cpu1['score_multi'], 0, ',', ' '); ?></td><td class="label-col">PassMark Score</td><td class="<?php echo getClass($comp_cpu2['score_multi'], $comp_cpu1['score_multi']); ?>"><?php echo number_format($comp_cpu2['score_multi'], 0, ',', ' '); ?></td></tr>
            <tr><td class="<?php echo getClass($comp_cpu1['price'], $comp_cpu2['price'], true); ?>"><?php echo number_format($comp_cpu1['price'], 0, ',', ' '); ?> Kč</td><td class="label-col">Cena</td><td class="<?php echo getClass($comp_cpu2['price'], $comp_cpu1['price'], true); ?>"><?php echo number_format($comp_cpu2['price'], 0, ',', ' '); ?> Kč</td></tr>
        </table>
    </div>

<?php else: ?>

    <header class="hero" style="padding: 2rem 2rem; min-height: auto;">
        <h1>Vyberte procesory</h1>
        <p>Pro zobrazení tabulky vyberte dva produkty.</p>

        <div class="vs-bar">
            <div class="vs-slot <?php echo ($comp_cpu1) ? 'filled' : ''; ?>">
                <?php if ($comp_cpu1): ?>
                    <i class="fas fa-check"></i> <?php echo htmlspecialchars($comp_cpu1['name']); ?>
                <?php else: ?>
                    <span style="opacity:0.5;">1. procesor</span>
                <?php endif; ?>
            </div>
            
            <div style="font-weight:bold; font-size:1.2rem;">VS</div>
            
            <div class="vs-slot">
                <span style="opacity:0.5;">2. procesor</span>
            </div>
        </div>

        <?php if(!empty($compare_ids)): ?>
            <a href="clear_compare.php" style="font-size:0.8rem; color:#ff6b6b; margin-top:10px; display:inline-block; text-decoration:none;">
                <i class="fas fa-trash"></i> Vymazat výběr
            </a>
        <?php endif; ?>
    </header>

    <div class="catalog-container">
        
        <aside class="filter-sidebar">
            <form action="procesory.php" method="GET" id="filterForm">
                
                <div class="filter-group">
                    <h4>Hledat</h4>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Např. Intel 13600..." 
                           style="width:100%; padding:0.8rem; border-radius:8px; border:1px solid rgba(255,255,255,0.1); background:var(--dark-bg); color:white;">
                </div>

                <div class="filter-group">
                    <h4>Výrobce</h4>
                    <label class="filter-option"><input type="checkbox" name="brand[]" value="Intel" <?php if(isset($_GET['brand']) && in_array('Intel', $_GET['brand'])) echo 'checked'; ?>> Intel</label>
                    <label class="filter-option"><input type="checkbox" name="brand[]" value="AMD" <?php if(isset($_GET['brand']) && in_array('AMD', $_GET['brand'])) echo 'checked'; ?>> AMD</label>
                </div>

                <div class="filter-group">
                    <h4>Socket</h4>
                    <label class="filter-option"><input type="checkbox" name="socket[]" value="LGA 1700" <?php if(isset($_GET['socket']) && in_array('LGA 1700', $_GET['socket'])) echo 'checked'; ?>> LGA 1700</label>
                    <label class="filter-option"><input type="checkbox" name="socket[]" value="AM5" <?php if(isset($_GET['socket']) && in_array('AM5', $_GET['socket'])) echo 'checked'; ?>> AM5</label>
                    <label class="filter-option"><input type="checkbox" name="socket[]" value="AM4" <?php if(isset($_GET['socket']) && in_array('AM4', $_GET['socket'])) echo 'checked'; ?>> AM4</label>
                </div>

                <div class="filter-group">
                    <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                        <h4>Cena do</h4>
                        <span id="priceVal" style="color:var(--primary-color); font-weight:bold;"><?php echo number_format($max_price, 0, ',', ' '); ?> Kč</span>
                    </div>
                    <input type="range" name="price" min="0" max="30000" step="500" value="<?php echo $max_price; ?>" oninput="document.getElementById('priceVal').innerText = new Intl.NumberFormat('cs-CZ').format(this.value) + ' Kč'">
                </div>

                <button type="submit" class="cta-button" style="width: 100%; font-size: 0.9rem;">Hledat / Filtrovat</button>
                <a href="procesory.php" style="display:block; text-align:center; margin-top:10px; color:var(--text-muted); font-size:0.8rem; text-decoration:none;">Zrušit filtry</a>
            </form>
        </aside>

        <main class="products-grid">
            <?php if (count($procesory) > 0): ?>
                <?php foreach ($procesory as $cpu): ?>
                    <div class="product-card">
                        <div class="product-header">
                            <span class="brand-badge <?php echo ($cpu['brand'] == 'Intel') ? 'brand-intel' : 'brand-amd'; ?>">
                                <?php echo htmlspecialchars($cpu['brand']); ?>
                            </span>
                            
                            <div class="product-icon">
                                <?php 
                                    // Bezpečné načtení cesty k obrázku (pokud sloupec image existuje)
                                    $imgName = $cpu['image'] ?? null;
                                    $imgPath = "images/" . htmlspecialchars((string)$imgName);
                                ?>
                                <?php if ($imgName && file_exists($imgPath)): ?>
                                    <img src="<?php echo $imgPath; ?>" alt="<?php echo htmlspecialchars($cpu['name']); ?>">
                                <?php else: ?>
                                    <i class="fas fa-microchip"></i>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="product-body">
                            <h3 class="product-title">
                                <a href="product.php?id=<?php echo $cpu['id']; ?>" style="text-decoration:none; color:inherit;">
                                    <?php echo htmlspecialchars($cpu['name']); ?>
                                 </a>
                            </h3>
                            <ul class="specs-list">
                                <li><span>Jádra / Vlákna:</span> <span><?php echo $cpu['cores']; ?> / <?php echo $cpu['threads']; ?></span></li>
                                <li><span>Socket:</span> <span><?php echo htmlspecialchars($cpu['socket']); ?></span></li>
                            </ul>
                            <span class="price-tag"><?php echo number_format($cpu['price'], 0, ',', ' '); ?> Kč</span>
                            
                            <?php $is_selected = in_array($cpu['id'], $compare_ids); ?>
                            <a href="add_compare.php?id=<?php echo $cpu['id']; ?>" class="btn-compare" 
                               style="<?php echo $is_selected ? 'background:var(--primary-color); color:white; border-color:var(--primary-color);' : ''; ?>">
                                <i class="<?php echo $is_selected ? 'fas fa-check' : 'fas fa-plus'; ?>"></i> 
                                <?php echo $is_selected ? 'Vybráno' : 'Porovnat'; ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                 <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: var(--card-bg); border-radius: 15px;">
                    <h3>Nenalezeno</h3>
                    <p>Zkuste změnit filtry nebo hledaný výraz.</p>
                    <a href="procesory.php" class="cta-button" style="margin-top:1rem;">Zobrazit vše</a>
                </div>
            <?php endif; ?>
        </main>
    </div>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>