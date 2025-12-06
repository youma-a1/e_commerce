<?php
header('Content-Type: text/html; charset=utf-8');
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - MotoShop</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin-top: 80px;
            background: #f5f5f5;
        }

        .faq-hero {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 3rem 2rem;
            text-align: center;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .faq-hero h1 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        .faq-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem 4rem;
        }

        .faq-item {
            background: white;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            box-shadow: 0 4px 20px rgba(220, 53, 69, 0.2);
        }

        .faq-question {
            padding: 1.5rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            background: rgba(220, 53, 69, 0.05);
        }

        .faq-question h3 {
            font-size: 1.2rem;
            color: #1a1a2e;
            margin: 0;
            flex: 1;
        }

        .faq-icon {
            font-size: 1.5rem;
            color: #dc3545;
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            padding: 0 1.5rem;
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
            padding: 0 1.5rem 1.5rem;
        }

        .faq-answer p {
            color: #666;
            line-height: 1.8;
            margin: 0;
        }

        .faq-category {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin: 2rem 0 1rem;
            font-size: 1.3rem;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .faq-hero h1 { font-size: 2rem; }
            .faq-question h3 { font-size: 1rem; }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="faq-hero">
        <h1>❓ Questions Fréquentes</h1>
        <p style="color: #666; font-size: 1.1rem; margin-top: 1rem;">
            Retrouvez toutes les réponses à vos questions sur l'achat de motos
        </p>
    </div>

    <div class="faq-container">
        
        <div class="faq-category">🏍️ Achat de motos</div>
        
        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Comment acheter une moto sur MotoShop ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Pour acheter une moto, parcourez notre catalogue, sélectionnez la moto qui vous intéresse, ajoutez-la à votre panier et finalisez votre commande. Vous pouvez également prendre rendez-vous pour un essai avant l'achat.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Les motos sont-elles garanties ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Oui, toutes nos motos d'occasion bénéficient d'une garantie constructeur ou d'une garantie vendeur. La durée et les conditions varient selon le modèle et l'année. Consultez la fiche détaillée de chaque moto pour plus d'informations.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Puis-je essayer la moto avant de l'acheter ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Absolument ! Nous encourageons tous nos clients à essayer les motos avant l'achat. Contactez-nous pour prendre rendez-vous. Un essai routier vous permettra de vous assurer que la moto correspond parfaitement à vos attentes.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Proposez-vous un financement ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Oui, nous proposons des solutions de financement adaptées à tous les budgets. Vous pouvez payer en plusieurs fois sans frais ou souscrire à un crédit moto avec nos partenaires bancaires. Contactez notre service commercial pour plus de détails.</p>
            </div>
        </div>

        <div class="faq-category">📦 Livraison & Reprise</div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Comment se passe la livraison ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Nous livrons dans toute la France. La moto est transportée par camion sécurisé jusqu'à votre domicile ou point de retrait. Les frais de livraison varient selon la distance. Vous pouvez également venir récupérer votre moto directement chez nous.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Reprenez-vous les motos d'occasion ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Oui ! Nous reprenons votre ancienne moto en échange ou en reprise cash. Envoyez-nous les photos et informations de votre moto, et nous vous ferons une estimation gratuite sous 24h. La reprise peut être déduite du prix de votre nouvelle moto.</p>
            </div>
        </div>

        <div class="faq-category">🔧 Entretien & SAV</div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Les motos sont-elles révisées avant la vente ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Oui, chaque moto passe par notre atelier pour un contrôle complet et une révision si nécessaire. Nous vérifions tous les points de sécurité (freins, pneus, éclairage, etc.) et effectuons les réparations nécessaires avant la mise en vente.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Proposez-vous un service après-vente ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Bien sûr ! Notre atelier est à votre disposition pour l'entretien courant, les réparations et les révisions de votre moto. Nous disposons de mécaniciens qualifiés et de pièces d'origine pour toutes les marques que nous vendons.</p>
            </div>
        </div>

        <div class="faq-category">📄 Démarches administratives</div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Comment se passent les démarches de carte grise ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Nous nous occupons de toutes les démarches administratives ! Vous n'avez qu'à nous fournir les documents nécessaires (justificatif d'identité, de domicile, permis de conduire) et nous gérons la carte grise. Vous recevrez votre nouvelle carte grise par courrier sous 2 à 4 semaines.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Quels documents faut-il pour acheter une moto ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Vous aurez besoin de : votre permis de conduire (permis A, A1 ou A2 selon la moto), une pièce d'identité, un justificatif de domicile de moins de 6 mois, et un RIB si vous payez par virement. Pour les motos de plus de 125cc, un permis moto (A ou A2) est obligatoire.</p>
            </div>
        </div>

        <div class="faq-category">💳 Paiement & Sécurité</div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Quels moyens de paiement acceptez-vous ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Nous acceptons les paiements par carte bancaire (sécurisé 3D Secure), virement bancaire, chèque de banque, et espèces (jusqu'à 1000€). Pour les financements, nous travaillons avec plusieurs organismes de crédit partenaires.</p>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question" onclick="toggleFaq(this)">
                <h3>Le paiement en ligne est-il sécurisé ?</h3>
                <span class="faq-icon">▼</span>
            </div>
            <div class="faq-answer">
                <p>Oui, toutes nos transactions sont 100% sécurisées. Nous utilisons le protocole SSL et le système 3D Secure pour protéger vos données bancaires. Aucune information sensible n'est stockée sur nos serveurs.</p>
            </div>
        </div>

        <div style="text-align: center; margin-top: 3rem; padding: 2rem; background: white; border-radius: 12px;">
            <h3 style="color: #dc3545; margin-bottom: 1rem;">Vous avez d'autres questions ?</h3>
            <p style="color: #666; margin-bottom: 1.5rem;">N'hésitez pas à nous contacter !</p>
            <a href="contact.php" style="display: inline-block; padding: 1rem 2rem; background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 700;">
                📞 Nous contacter
            </a>
        </div>
    </div>

    <script>
        function toggleFaq(element) {
            const faqItem = element.parentElement;
            const wasActive = faqItem.classList.contains('active');
            
            // Fermer tous les autres items
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Ouvrir celui cliqué si il n'était pas déjà ouvert
            if (!wasActive) {
                faqItem.classList.add('active');
            }
        }
    </script>

    <?php include 'footer.php'; ?>
</body>
</html>