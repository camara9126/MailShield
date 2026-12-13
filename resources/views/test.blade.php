<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MailShield — Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

</head>

<body>

    <div class="dashboard">

        
        <header class="header">

            <div>
                <h1>🛡️ MailShield</h1>
                <p>Tableau de bord de sécurité</p>
                <p id="userInfo"></p>
            </div>

            <button type="button" id="logoutButton">
                Déconnexion
            </button>
            
        </header>


        <main>

            <div id="dashboardContent">

                <section class="overview">

                    <h2>📊 Vue d'ensemble</h2>


                    <div class="cards">

                        <div class="card">

                            <span class="card-title">
                                Emails analysés
                            </span>

                            <strong id="total">
                                {{ $stats['total'] }}
                            </strong>

                        </div>


                        <div class="card">

                            <span class="card-title">
                                Score moyen
                            </span>

                            <strong id="averageScore">
                                {{ $stats['average_score'] }}/100
                            </strong>

                        </div>


                        <div class="card low">

                            <span class="card-title">
                                🟢 Risque faible
                            </span>

                            <strong id="low">
                                {{ $stats['low'] }}
                            </strong>

                        </div>


                        <div class="card medium">

                            <span class="card-title">
                                🟠 Risque moyen
                            </span>

                            <strong id="medium">
                                {{ $stats['medium'] }}
                            </strong>

                        </div>


                        <div class="card high">

                            <span class="card-title">
                                🔴 Risque élevé
                            </span>

                            <strong id="high">
                                {{ $stats['high'] }}
                            </strong>

                        </div>


                        <div class="card critical">

                            <span class="card-title">
                                🚨 Risque critique
                            </span>

                            <strong id="critical">
                                {{ $stats['critical'] }}
                            </strong>

                        </div>

                    </div>


                    <div class="risk-charts-container">
                        <div class="risk-chart-card">
                            <h3>Répartition des niveaux de risque</h3>

                            <div id="riskChart" role="img" aria-label="Graphique de répartition des niveaux de risque">
                                <p>Chargement du graphique...</p>
                            </div>
                        </div>

                        <div class="risk-chart-card">
                            <h3>Évolution quotidienne des analyses</h3>

                            <div id="dailyAnalysisChart" role="img" aria-label="Nombre d'emails analysés par jour">
                                <p>Chargement du graphique...</p>
                            </div>
                        </div>
                    </div>

                </section>


                <section class="signals">

                    <div class="signal-card">

                        <span>
                            ⚠️ Signaux détectés
                        </span>

                        <strong id="totalWarnings">
                            0
                        </strong>

                    </div>

                </section>


                <div class="history-filter">

                    <label for="riskFilter">
                        Filtrer :
                    </label>

                    <select id="riskFilter">

                        <option value="all">
                            Toutes
                        </option>

                        <option value="low">
                            🟢 Risque faible
                        </option>

                        <option value="medium">
                            🟠 Risque moyen
                        </option>

                        <option value="high">
                            🔴 Risque élevé
                        </option>

                        <option value="critical">
                            🚨 Risque critique
                        </option>

                    </select>

                </div>

                
                <section class="history">

                    <h2>🕐 Dernières analyses</h2>

                    <div id="historyList">
                        <p class="empty-history">
                            @if($recentAnalyses->isEmpty())

                                <div class="p-8 text-center text-gray-500">
                                    Aucune analyse disponible pour le moment.
                                </div>

                            @else
                                @foreach($recentAnalyses as $analysis)
                                    
                                    <div class="history-info">
                                        <div class="history-sender">
                                            {{ $analysis->sender ?? 'Expéditeur inconnu' }}
                                        </div>
                                        <div class="history-subject">
                                            {{ $analysis->subject ?? 'Sans sujet' }}
                                        </div>
                                        <div class="history-subject">
                                            
                                        </div>
                                    </div>

                                    <div class="history-score">
                                        {{$analysis->score}} / 100
                                    </div>

                                    <div class="history-level level-${analysis.level}">
                                        {{ ucfirst($analysis->level) }}
                                    </div>
                                @endforeach
                            @endif
                            
                        
                            Chargement de l'historique...
                        </p>

                    </div>

                    
                    <div id="historyPagination" class="history-pagination">
                        <button type="button" id="previousPage" disabled>
                            ← Précédent
                        </button>

                        <span id="pageInfo" aria-live="polite">
                            Page 1 sur 1
                        </span>

                        <button type="button" id="nextPage" disabled>
                            Suivant →
                        </button>
                    </div>


                </section>


                <section class="analysis-detail" id="analysisDetail">

                    <div class="detail-header">

                        <h2>🔎 Détail de l'analyse</h2>

                        <button id="closeDetail">
                            ✕
                        </button>

                    </div>

                    <div id="detailContent">

                        <p>
                            Sélectionnez une analyse dans l'historique.
                        </p>

                    </div>

                </section>


                <section class="status">

                    <p id="status">
                        Chargement des statistiques...
                    </p>

                </section>
            </div>

        </main>

    </div>

    <script src="api.js"></script>
    <script src="dashboard.js"></script>

</body>

</html>