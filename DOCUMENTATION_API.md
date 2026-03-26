# 📚 DOCUMENTATION API - SYSTÈME SGEE (Gestion d'Enrôlement aux Examens)

## 🔗 Base URL
```
http://127.0.0.1:8000/api
```

---

## 📋 TABLE DES MATIÈRES

1. [Endpoints Publics](#1-endpoints-publics)
2. [Workflow Candidat](#2-workflow-candidat)
3. [Workflow Administrateur](#3-workflow-administrateur)
4. [Endpoints Protégés Candidat](#4-endpoints-protégés-candidat)

---

## 1. ENDPOINTS PUBLICS

### 1.1 Liste des Concours
**GET** `/concours`

**Description** : Récupère la liste de tous les concours disponibles

**Headers** :
```json
{
  "Accept": "application/json"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "total": 1,
  "concours": [
    {
      "id": 1,
      "numero_concours": "ESTLC2026",
      "libelle_concours": "Concours d'entrée ESTLC 2026",
      "session_concours": "2026",
      "cursus": "LICENCE",
      "date_debut": "2026-01-01",
      "date_fin": "2026-03-31",
      "date_examen": "2026-04-15",
      "frais_inscription": "25000.00",
      "status": "en_cours"
    }
  ]
}
```

---

### 1.2 Liste des Régions
**GET** `/regions`

**Description** : Récupère la liste de toutes les régions du Cameroun

**Headers** :
```json
{
  "Accept": "application/json"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "total": 10,
  "regions": [
    {
      "id": 1,
      "code_region": "AD",
      "nom_region": "Adamaoua",
      "chef_lieu": "Ngaoundéré"
    }
  ]
}
```

---

### 1.3 Liste des Filières
**GET** `/filieres`

**Description** : Récupère la liste de toutes les filières disponibles

**Headers** :
```json
{
  "Accept": "application/json"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "total": 6,
  "filieres": [
    {
      "id": 1,
      "code_filiere": "AMA",
      "libelle_filiere": "Administration et Management des Affaires",
      "description_filiere": "Formation en gestion d'entreprise et management"
    }
  ]
}
```

---

### 1.4 Liste des Centres d'Examen
**GET** `/centres-examen`

**Description** : Récupère la liste de tous les centres d'examen

**Headers** :
```json
{
  "Accept": "application/json"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "total": 4,
  "centres": [
    {
      "id": 1,
      "code_centre": "CE-DLA-01",
      "nom_centre": "Centre d'examen de Douala - ESTLC",
      "adresse": "BP 22 Ambam, Douala",
      "capacite": 200
    }
  ]
}
```

---

### 1.5 Liste des Centres de Dépôt
**GET** `/centres-depot`

**Description** : Récupère la liste de tous les centres de dépôt de dossiers

**Headers** :
```json
{
  "Accept": "application/json"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "total": 3,
  "centres": [
    {
      "id": 1,
      "nom_centre": "Centre de dépôt ESTLC Douala",
      "adresse": "Campus ESTLC, BP 22 Ambam",
      "telephone": "+237222482412"
    }
  ]
}
```

---

## 2. WORKFLOW CANDIDAT

### 2.1 Inscription du Candidat
**POST** `/register`

**Description** : Créer un compte candidat pour un concours spécifique

**Headers** :
```json
{
  "Accept": "application/json",
  "Content-Type": "application/json"
}
```

**Body** :
```json
{
  "nom": "DUPONT",
  "prenom": "Jean",
  "email": "jean.dupont@email.com",
  "telephone": "+237690123456",
  "password": "password123",
  "password_confirmation": "password123",
  "code_concours": "ESTLC2026"
}
```

**Réponse (201)** :
```json
{
  "success": true,
  "message": "Compte créé avec succès pour le concours Concours d'entrée ESTLC 2026",
  "candidat": {
    "id": 1,
    "nom": "Jean DUPONT",
    "email": "jean.dupont@email.com",
    "telephone": "+237690123456"
  },
  "concours": {
    "numero_concours": "ESTLC2026",
    "libelle_concours": "Concours d'entrée ESTLC 2026",
    "frais_inscription": "25000.00"
  },
  "prochaine_etape": "Veuillez payer les frais d'inscription de 25000.00 FCFA",
  "instructions": {
    "action": "Appelez l'endpoint POST /api/payer-frais",
    "donnees_requises": ["email", "code_concours", "montant_paye"]
  }
}
```

---

### 2.2 Déclaration du Paiement
**POST** `/payer-frais`

**Description** : Le candidat déclare avoir effectué le paiement des frais d'inscription

**Headers** :
```json
{
  "Accept": "application/json",
  "Content-Type": "application/json"
}
```

**Body** :
```json
{
  "email": "jean.dupont@email.com",
  "code_concours": "ESTLC2026",
  "montant_paye": 25000
}
```

**Réponse (201)** :
```json
{
  "success": true,
  "message": "Frais d'examen déclarés avec succès",
  "candidat": {
    "nom": "Jean DUPONT",
    "email": "jean.dupont@email.com",
    "telephone": "+237690123456"
  },
  "concours": {
    "numero_concours": "ESTLC2026",
    "libelle_concours": "Concours d'entrée ESTLC 2026",
    "frais_inscription": "25000.00 FCFA"
  },
  "paiement": {
    "montant_paye": "25000 FCFA",
    "status": "en_attente",
    "date": "08/01/2026 10:04"
  },
  "instructions": {
    "etape_1": "Votre demande de paiement a été enregistrée",
    "etape_2": "L'administration va vérifier votre paiement",
    "etape_3": "Vous recevrez un CODE DE PAIEMENT une fois validé",
    "etape_4": "Connectez-vous avec : email + code_paiement + password"
  }
}
```

---

## 3. WORKFLOW ADMINISTRATEUR

### 3.1 Connexion Admin
**POST** `/admin/login`

**Description** : Connexion de l'administrateur (sans code de paiement)

**Headers** :
```json
{
  "Accept": "application/json",
  "Content-Type": "application/json"
}
```

**Body** :
```json
{
  "email": "prince@gmail.com",
  "password": "Prince@2025"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "message": "Connexion admin réussie",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "token_type": "bearer",
  "expires_in": 3600,
  "admin": {
    "id": 1,
    "name": "prince",
    "email": "prince@gmail.com",
    "role": "admin"
  }
}
```

---

### 3.2 Liste des Paiements en Attente
**GET** `/admin/paiements-en-attente`

**Description** : Récupère la liste de tous les paiements en attente de validation

**Headers** :
```json
{
  "Accept": "application/json",
  "Authorization": "Bearer {admin_token}"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "total": 1,
  "paiements_en_attente": [
    {
      "paiement_id": 1,
      "candidat": {
        "nom": "Jean DUPONT",
        "email": "jean.dupont@email.com",
        "telephone": "+237690123456"
      },
      "concours": {
        "numero_concours": "ESTLC2026",
        "libelle_concours": "Concours d'entrée ESTLC 2026"
      },
      "montant": "25000.00",
      "date_paiement": "2026-01-08",
      "mode_paiement": "mobile_money"
    }
  ]
}
```

---

### 3.3 Valider un Paiement
**POST** `/admin/valider-paiement/{id}`

**Description** : L'admin valide un paiement et génère un code de paiement pour le candidat

**Headers** :
```json
{
  "Accept": "application/json",
  "Content-Type": "application/json",
  "Authorization": "Bearer {admin_token}"
}
```

**Body** :
```json
{
  "code_paiement": "PAY-ESTLC-2026-001",
  "numero_inscription": "AM1234",
  "commentaire": "Paiement validé par l'admin"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "message": "Paiement validé avec succès",
  "code_genere": "PAY-2026-92C918",
  "candidat": {
    "nom": "Jean DUPONT",
    "email": "jean.dupont@email.com",
    "numero_inscription": "AM7120"
  },
  "instructions": {
    "action": "Envoyez ce CODE au candidat par email ou SMS",
    "code": "PAY-2026-92C918",
    "message_a_envoyer": "Bonjour Jean, votre paiement a été validé. Votre code de connexion est : PAY-2026-92C918"
  }
}
```

---

### 3.4 Rejeter un Paiement
**POST** `/admin/rejeter-paiement/{id}`

**Description** : L'admin rejette un paiement avec un motif

**Headers** :
```json
{
  "Accept": "application/json",
  "Content-Type": "application/json",
  "Authorization": "Bearer {admin_token}"
}
```

**Body** :
```json
{
  "motif": "Montant incorrect ou reçu bancaire invalide"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "message": "Paiement rejeté",
  "candidat": {
    "nom": "Jean DUPONT",
    "email": "jean.dupont@email.com"
  },
  "motif": "Montant incorrect ou reçu bancaire invalide"
}
```

---

## 4. ENDPOINTS PROTÉGÉS CANDIDAT

### 4.1 Connexion Candidat
**POST** `/login`

**Description** : Connexion du candidat avec email, password et code de paiement (reçu après validation admin)

**Headers** :
```json
{
  "Accept": "application/json",
  "Content-Type": "application/json"
}
```

**Body** :
```json
{
  "email": "jean.dupont@email.com",
  "password": "password123",
  "code_paiement": "PAY-2026-92C918"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "message": "Connexion réussie ! Bienvenue Jean",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "token_type": "bearer",
  "expires_in": 3600,
  "candidat": {
    "id": 1,
    "nom_complet": "Jean DUPONT",
    "email": "jean.dupont@email.com",
    "status": "paiement_valide",
    "enroulement_termine": false
  }
}
```

---

### 4.2 Mon Profil
**GET** `/me`

**Description** : Récupère les informations du candidat connecté

**Headers** :
```json
{
  "Accept": "application/json",
  "Authorization": "Bearer {candidat_token}"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "user": {
    "id": 2,
    "name": "Jean DUPONT",
    "email": "jean.dupont@email.com",
    "role": "candidat",
    "candidat": {
      "id": 1,
      "nom_candidat": "DUPONT",
      "prenom_candidat": "Jean",
      "telephone": "+237690123456",
      "status": "paiement_valide"
    }
  }
}
```

---

### 4.3 Statut de l'Enroulement
**GET** `/mon-enroulement`

**Description** : Récupère le statut de l'enroulement du candidat

**Headers** :
```json
{
  "Accept": "application/json",
  "Authorization": "Bearer {candidat_token}"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "candidat": {
    "nom_complet": "Jean DUPONT",
    "status": "paiement_valide",
    "enroulement_complet": false
  },
  "enroulement": {
    "numero_inscription": "AM7120",
    "code_candidat": "392173",
    "concours": "Concours d'entrée ESTLC 2026"
  }
}
```

---

### 4.4 Compléter l'Enroulement
**POST** `/completer-enroulement`

**Description** : Le candidat complète son dossier d'enrôlement avec toutes les informations requises

**Headers** :
```json
{
  "Accept": "application/json",
  "Content-Type": "application/json",
  "Authorization": "Bearer {candidat_token}"
}
```

**Body** :
```json
{
  "date_naissance": "1995-05-15",
  "lieu_naissance": "Douala",
  "sexe": "Masculin",
  "nationalite": "Cameroun",
  "region_origine": "Littoral",
  "departement_origine": "Wouri",
  "cni": "123456789",
  "adresse": "Akwa, Douala",
  "langue": "Francais",
  "nom_pere": "DUPONT Pierre",
  "telephone_pere": "+237690111111",
  "nom_mere": "DUPONT Marie",
  "telephone_mere": "+237690222222",
  "filiere_id": 1,
  "diplome_admission": "Baccalauréat C",
  "mention": "BIEN",
  "annee_diplome": 2020,
  "etablissement_origine": "Lycée de Douala",
  "centre_examen_id": 1,
  "centre_depot_id": 1
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "message": "Enrôlement complété avec succès !",
  "candidat": {
    "nom_complet": "Jean DUPONT",
    "numero_inscription": "AM7120",
    "code_candidat": "392173",
    "status": "enroulement_complet"
  },
  "informations_academiques": {
    "filiere": {
      "id": 1,
      "nom": "Administration et Management des Affaires"
    },
    "centre_examen": {
      "id": 1,
      "nom": "Centre d'examen de Douala - ESTLC",
      "adresse": "BP 22 Ambam, Douala"
    },
    "centre_depot": {
      "id": 1,
      "nom": "Centre de dépôt ESTLC Douala",
      "adresse": "Campus ESTLC, BP 22 Ambam"
    }
  },
  "prochaine_etape": "Récupérez vos données via /api/donnees-fiche pour générer votre fiche"
}
```

---

### 4.5 Récupérer les Données de la Fiche (pour PDF)
**GET** `/donnees-fiche`

**Description** : Récupère toutes les données du candidat en JSON pour générer la fiche d'inscription PDF côté frontend

**Headers** :
```json
{
  "Accept": "application/json",
  "Authorization": "Bearer {candidat_token}"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "data": {
    "concours": {
      "libelle": "Concours d'entrée ESTLC 2026",
      "cursus": "LICENCE",
      "annee": "2026"
    },
    "numero_inscription": "AM7120",
    "code_candidat": "392173",
    "informations_personnelles": {
      "nom": "DUPONT",
      "prenom": "Jean",
      "date_naissance": "1995-05-15",
      "lieu_naissance": "Douala",
      "sexe": "Masculin",
      "nationalite": "Cameroun",
      "cni": "123456789",
      "telephone": "+237690123456",
      "email": "jean.dupont@email.com",
      "langue": "Francais",
      "adresse": "Akwa, Douala",
      "region_origine": "Littoral",
      "departement_origine": "Wouri"
    },
    "informations_academiques": {
      "filiere": "Administration et Management des Affaires",
      "diplome_admission": "Baccalauréat C",
      "mention": "BIEN",
      "annee_diplome": 2020,
      "etablissement_origine": "Lycée de Douala",
      "centre_examen": {
        "nom": "Centre d'examen de Douala - ESTLC",
        "adresse": "BP 22 Ambam, Douala"
      },
      "centre_depot": {
        "nom": "Centre de dépôt ESTLC Douala",
        "adresse": "Campus ESTLC, BP 22 Ambam"
      }
    },
    "parents": {
      "nom_pere": "DUPONT PIERRE",
      "telephone_pere": "+237690111111",
      "nom_mere": "DUPONT MARIE",
      "telephone_mere": "+237690222222"
    },
    "qr_code_data": "{\"numero_inscription\":\"AM7120\",\"code_candidat\":\"392173\",\"nom\":\"DUPONT\",\"prenom\":\"Jean\"}",
    "date_impression": "08/01/2026"
  }
}
```

---

### 4.6 Upload de Document
**POST** `/upload-document`

**Description** : Upload d'un document (CNI, diplôme, photo, etc.)

**Headers** :
```json
{
  "Accept": "application/json",
  "Authorization": "Bearer {candidat_token}",
  "Content-Type": "multipart/form-data"
}
```

**Body (FormData)** :
```
type_document: "cni"  // Valeurs possibles: cni, diplome, photo, acte_naissance
fichier: [FILE]       // Fichier (max 5MB)
```

**Réponse (201)** :
```json
{
  "success": true,
  "message": "Document uploadé avec succès",
  "document": {
    "id": 1,
    "type": "cni",
    "url": "http://127.0.0.1:8000/storage/documents/1_cni_1767867021.txt"
  }
}
```

---

### 4.7 Déconnexion
**POST** `/logout`

**Description** : Déconnexion du candidat

**Headers** :
```json
{
  "Accept": "application/json",
  "Authorization": "Bearer {candidat_token}"
}
```

**Réponse (200)** :
```json
{
  "success": true,
  "message": "Déconnexion réussie"
}
```

---

## 📊 CODES D'ERREUR

| Code | Description |
|------|-------------|
| 200  | Succès |
| 201  | Créé avec succès |
| 401  | Non authentifié |
| 403  | Accès refusé |
| 404  | Ressource introuvable |
| 422  | Erreur de validation |
| 500  | Erreur serveur |

---

## 🔐 AUTHENTIFICATION

L'API utilise **JWT (JSON Web Token)** pour l'authentification.

**Format du token** :
```
Authorization: Bearer {token}
```

**Durée de validité** : 3600 secondes (1 heure)

---

## 📝 NOTES IMPORTANTES

1. **Workflow Candidat** :
   - Inscription → Paiement → Attente validation admin → Connexion avec code → Compléter enroulement → Télécharger fiche

2. **Rôles** :
   - `candidat` : Accès aux endpoints candidat
   - `admin` : Accès aux endpoints admin

3. **Status Candidat** :
   - `en_attente` : Paiement déclaré, en attente de validation
   - `paiement_valide` : Paiement validé par l'admin, peut se connecter
   - `enroulement_complet` : Dossier complété, peut télécharger la fiche
   - `valide` : Candidature validée
   - `rejete` : Candidature rejetée

4. **Génération PDF** :
   - Le backend retourne les données en JSON via `/api/donnees-fiche`
   - Le frontend génère le PDF avec une bibliothèque JS (jsPDF, pdfmake)
   - Le QR code est généré côté frontend avec les données JSON fournies

---

## 🛠️ TECHNOLOGIES

- **Backend** : Laravel 12 (PHP 8.2+)
- **Authentification** : JWT (tymon/jwt-auth)
- **Base de données** : MySQL
- **Format de réponse** : JSON

---

## 📞 SUPPORT

Pour toute question ou problème, contactez l'équipe de développement.

**Date de dernière mise à jour** : 08/01/2026
