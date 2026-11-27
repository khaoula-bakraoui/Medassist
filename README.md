# MedAssist — Plateforme de Gestion Médicale & Aide à la Décision

**MedAssist** est une application web développée dans le cadre d'un stage au **CHU Mohammed VI d'Oujda**. Elle permet aux médecins de centraliser le suivi de leurs patients, de planifier leurs consultations et de bénéficier d'une synthèse clinique assistée par intelligence artificielle.

---

## Fonctionnalités principales

- **Authentification & Espace Médecin :** Connexion sécurisée avec gestion des sessions et isolation des données par praticien connecté.
- **Tableau de bord analytique :** Vue synthétique en temps réel du nombre de patients, rendez-vous, observations et suivis médicaux.
- **Gestion complète des dossiers patients :** Création, consultation détaillée, mise à jour et recherche rapide (numéro de dossier, identité, groupe sanguin, allergies, antécédents).
- **Planification des rendez-vous :** Enregistrement des consultations avec date, heure, motif et suivi des statuts.
- **Observations & Suivi médical :** Traçabilité chronologique des notes cliniques, traitements prescrits et prochains rendez-vous.
- **Module d'Analyse IA :** Génération automatique d'une synthèse clinique et estimation probabiliste orientée à partir des observations enregistrées pour le patient.

---

## Architecture du projet

```text
PROJET_STAGE_CHU/
├── public/                     # Interface et logique applicative (PHP / HTML / CSS)
│   ├── images/                 # Ressources graphiques
│   ├── login.php               # Authentification du médecin
│   ├── dashboard.php           # Tableau de bord principal
│   ├── patients.php            # Liste et gestion des patients
│   ├── voir_patient.php        # Dossier médical détaillé
│   ├── rendez_vous.php         # Gestion des consultations
│   ├── observations.php        # Historique des observations cliniques
│   ├── suivi_medical.php       # Suivi des traitements
│   ├── analyse_ia.php          # Module d'aide à la décision clinique
│   └── rechercher.php          # Recherche multicritère
└── SQL/
    └── projet_chu.sql          # Script de structure de la base de données MySQL
