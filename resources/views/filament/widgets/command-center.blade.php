
<div class="inventory-overview">
    <div class="inventory-heading">
        <div>
            <span class="inventory-eyebrow">OPTIQUE EMMANUEL</span>
            <h2>État de l'inventaire</h2>
            <p>Un aperçu rapide de vos produits et de vos stocks.</p>
        </div>

    
    </div>

    <div class="inventory-layout">
        <div class="inventory-chart-area">
            <div
                class="inventory-donut"
                style="--healthy: {{ $healthyPercent }}%; --healthy-low: {{ $healthyAndLowPercent }}%;"
            >
                <div class="inventory-donut-center">
                    <strong>{{ $totalVariants }}</strong>
                    <span>VARIANTES</span>
                </div>
            </div>

            <div class="inventory-legend">
                <div>
                    <span class="legend-dot legend-healthy"></span>
                    <span>Stock suffisant</span>
                    
                </div>

                <div>
                    <span class="legend-dot legend-low"></span>
                    <span>Stock faible</span>
                    
                </div>

                <div>
                    <span class="legend-dot legend-empty"></span>
                    <span>Épuisé</span>
                    
                </div>
            </div>
        </div>

        
</div>
