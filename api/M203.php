<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M203 – Travaux et exercices</title>
    <!-- FontAwesome الأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #090407;
            background-image: radial-gradient(circle at top right, rgba(255, 45, 100, 0.22), transparent 40%),
                              radial-gradient(circle at bottom left, rgba(120, 0, 45, 0.25), transparent 40%);
            color: #fff;
            min-height: 100vh;
            padding: 40px 20px;
        }

        /* Container الرئيسي */
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header الصفحة */
        .header-section {
            margin-bottom: 40px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #ff4c73;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .back-btn:hover {
            transform: translateX(-5px);
            color: #ff426f;
        }

        .title-sub {
            color: #ff4c73;
            letter-spacing: 2px;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 700;
        }

        .title-main {
            font-size: 36px;
            font-weight: 700;
            margin-top: 5px;
            background: linear-gradient(90deg, #fff, #ff426f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* شبكة الـ Cards */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
        }

        /* Card Single Design */
        .card {
            background: linear-gradient(145deg, rgba(55, 8, 25, 0.88), rgba(20, 3, 10, 0.92));
            border: 1px solid rgba(255, 55, 105, 0.35);
            border-radius: 16px;
            padding: 25px;
            position: relative;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #ff426f;
            box-shadow: 0 0 25px rgba(255, 40, 100, 0.25), 0 0 60px rgba(255, 20, 80, 0.12);
        }

        .card-number {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 12px;
            font-weight: 700;
            color: #80656e;
        }

        .card-icon {
            width: 45px;
            height: 45px;
            background: rgba(255, 40, 95, 0.12);
            border: 1px solid rgba(255, 55, 105, 0.5);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ff527d;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .card h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #fff;
        }

        .card p {
            font-size: 13px;
            color: #bfb3b8;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        /* الأزرار داخل Card */
        .card-buttons {
            display: flex;
            gap: 12px;
        }

        .btn {
            flex: 1;
            padding: 10px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-github {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-github:hover {
            background: #ff426f;
            border-color: #ff426f;
        }

        .btn-docs {
            background: rgba(255, 40, 95, 0.15);
            color: #ff6388;
            border: 1px solid rgba(255, 55, 105, 0.4);
        }

        .btn-docs:hover {
            background: #ff426f;
            color: #fff;
            box-shadow: 0 0 15px rgba(255, 40, 100, 0.3);
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- زر العودة -->
        <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Retour au portfolio</a>

        <!-- عنوان الصفحة -->
        <div class="header-section">
            <span class="title-sub">MODULE M203</span>
            <h1 class="title-main">Gestion des données</h1>
        </div>

        

            <!-- شبكة الكارتات -->
        <div class="cards-grid">

        
            

            <!-- Card 1 -->
            <div class="card">
                <span class="card-number">1</span>
                <div>
                    <div class="card-icon"><i class="fas fa-code"></i></div>
                    <h3>Atelier 1 – Requêtes SQL, calculs, optimisation et sécurité</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport_Workshop1_SQL.pdf" target="_blank" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                    
                </div>
            </div>
            <!-- Card 2 -->
            <div class="card">
                <span class="card-number">2</span>
                <div>
                    <div class="card-icon"><i class="fas fa-code"></i></div>
                    <h3>Atelier 2 – Procédures stockées et fonctions MySQL</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport_Workshop2_MySQL.pdf" target="_blank" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                    
                </div>
            </div>
            <!-- Card 3-->
            <div class="card">
                <span class="card-number">3</span>
                <div>
                    <div class="card-icon"><i class="fas fa-code"></i></div>
                    <h3>Atelier 3 – Gestion d’un centre de formation avec des procédures et fonctions stockées</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport_Workshop3.pdf" target="_blank" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                    
                </div>
            </div>
            <!-- Card 4-->
            <div class="card">
                <span class="card-number">4</span>
                <div>
                    <div class="card-icon"><i class="fas fa-code"></i></div>
                    <h3>Atelier 4 – Curseurs MySQL</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport_Atelier4_Curseurs.pdf" target="_blank" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                    
                </div>
            </div>
            <!-- Card 5-->
            <div class="card">
                <span class="card-number">5</span>
                <div>
                    <div class="card-icon"><i class="fas fa-code"></i></div>
                    <h3>Atelier 5 – MySQL</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport_Atelier5.pdf" target="_blank" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                    
                </div>
            </div>
             <!-- Card 6-->
            <div class="card">
                <span class="card-number">6</span>
                <div>
                    <div class="card-icon"><i class="fas fa-code"></i></div>
                    <h3>Atelier 6 – Déclencheurs MySQL</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport_Workshop6.pdf" target="_blank" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                    
                </div>
            </div>
            <!-- Card 7-->
            <div class="card">
                <span class="card-number">7</span>
                <div>
                    <div class="card-icon"><i class="fas fa-code"></i></div>
                    <h3>Atelier 7 – SQL avancé : procédures, fonctions et déclencheurs MySQL</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport_Workshop7.pdf" target="_blank" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                    
                </div>
            </div>
            <!-- Card 8-->
            <div class="card">
                <span class="card-number">8</span>
                <div>
                    <div class="card-icon"><i class="fas fa-code"></i></div>
                    <h3>Exemple EFF</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport_EFF.pdf" target="_blank" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                    
                </div>
            </div>
            <!-- Atelier MongoDB 1 -->
            <div class="card">
                <span class="card-number">9</span>
                <div>
                    <div class="card-icon"><i class="fas fa-database"></i></div>
                    <h3>Atelier 1 – MongoDB</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport%20Atelier%201%20MongoDB.pdf" target="_blank" rel="noopener noreferrer" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                </div>
            </div>
            <!-- Atelier MongoDB 2 -->
            <div class="card">
                <span class="card-number">10</span>
                <div>
                    <div class="card-icon"><i class="fas fa-database"></i></div>
                    <h3>Atelier 2 – MongoDB</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport%20Atelier%202%20MongoDB.pdf" target="_blank" rel="noopener noreferrer" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                </div>
            </div>
            <!-- Atelier MongoDB 3 -->
            <div class="card">
                <span class="card-number">11</span>
                <div>
                    <div class="card-icon"><i class="fas fa-database"></i></div>
                    <h3>Atelier 3 – MongoDB</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport%20Atelier%203%20MongoDB.pdf" target="_blank" rel="noopener noreferrer" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                </div>
            </div>
            <!-- Atelier MongoDB 4 -->
            <div class="card">
                <span class="card-number">12</span>
                <div>
                    <div class="card-icon"><i class="fas fa-database"></i></div>
                    <h3>Atelier 4 – MongoDB</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport%20Atelier%204%20MongoDB.pdf" target="_blank" rel="noopener noreferrer" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                </div>
            </div>
            <!-- Atelier MongoDB 5 -->
            <div class="card">
                <span class="card-number">13</span>
                <div>
                    <div class="card-icon"><i class="fas fa-database"></i></div>
                    <h3>Atelier 5 – MongoDB</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport%20Atelier%205%20MongoDB.pdf" target="_blank" rel="noopener noreferrer" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                </div>
            </div>
            <!-- Atelier MongoDB 6 -->
            <div class="card">
                <span class="card-number">14</span>
                <div>
                    <div class="card-icon"><i class="fas fa-database"></i></div>
                    <h3>Atelier 6 – MongoDB</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/Rapport%20Atelier%206%20MongoDB.pdf" target="_blank" rel="noopener noreferrer" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                </div>
            </div>
             <!-- Atelier MongoDB 7 -->
            <div class="card">
                <span class="card-number">15</span>
                <div>
                    <div class="card-icon"><i class="fas fa-database"></i></div>
                    <h3>Atelier 7 –  EFF</h3>
                </div>
                <div class="card-buttons">
                    <a href="/docs/M203/at7mongodb.pdf" target="_blank" rel="noopener noreferrer" class="btn btn-github">
                        <i class="fas fa-file-pdf"></i>Consulter
                    </a>
                </div>
            </div>


            

            

            

            

            

            
            
            


             

            

        </div>
    </div>


           
            

            

        
    

</body>
</html>
