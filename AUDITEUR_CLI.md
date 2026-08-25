# Commande CLI - Création d'Auditeur

Cette documentation explique comment créer un auditeur via la ligne de commande.

## 🚀 Commande

```bash
php artisan auditeur:create
```

## 📋 Modes d'utilisation

### 1. Mode Interactif (Recommandé)

Le mode interactif vous guide pas à pas dans la création d'un auditeur :

```bash
php artisan auditeur:create --interactive
```

Ou simplement :

```bash
php artisan auditeur:create
```

Vous serez invité à saisir :
- Nom de famille ✅ (requis)
- Prénoms ✅ (requis)
- Email ✅ (requis)
- Mot de passe ✅ (requis, min 8 caractères, masqué)
- Genre ✅ (requis : M, F, Autre)
- Type de dossier ✅ (requis : VAP, Direct)
- Pays de résidence ✅ (requis)
- Téléphone (optionnel)
- WhatsApp (optionnel)
- Centre (optionnel)
- Indicatif pays (optionnel)
- Ville de naissance (optionnel)
- Pays de naissance (optionnel)
- Ville de résidence (optionnel)

### 2. Mode Options (Rapide)

Créez un auditeur en une seule ligne avec toutes les informations :

```bash
php artisan auditeur:create \
  --nom="Kouassi" \
  --prenoms="Jean-Paul" \
  --mail="jean.kouassi@example.com" \
  --password="motdepasse123" \
  --genre="M" \
  --genre-dossier="Direct" \
  --pays-residence="Côte d'Ivoire" \
  --contact="+225 07 12 34 56 78" \
  --whatsapp="+225 07 12 34 56 78" \
  --centre="Abidjan"
```

## 📊 Exemples

### Exemple 1 : Auditeur Direct (Masculin)

```bash
php artisan auditeur:create \
  --nom="Diallo" \
  --prenoms="Mamadou" \
  --mail="mamadou.diallo@citech.com" \
  --password="Secure123!" \
  --genre="M" \
  --genre-dossier="Direct" \
  --pays-residence="Sénégal" \
  --contact="+221 77 123 45 67" \
  --centre="Dakar"
```

### Exemple 2 : Auditeur VAP (Féminin)

```bash
php artisan auditeur:create \
  --nom="Nkrumah" \
  --prenoms="Ama Akosua" \
  --mail="ama.nkrumah@citech.com" \
  --password="Password2024" \
  --genre="F" \
  --genre-dossier="VAP" \
  --pays-residence="Ghana" \
  --contact="+233 24 567 8901" \
  --whatsapp="+233 24 567 8901" \
  --centre="Accra"
```

### Exemple 3 : Auditeur avec informations minimales

```bash
php artisan auditeur:create \
  --nom="Touré" \
  --prenoms="Ibrahim" \
  --mail="ibrahim.toure@citech.com" \
  --password="monmotdepasse" \
  --genre="M" \
  --genre-dossier="Direct" \
  --pays-residence="Mali"
```

## ✅ Champs requis

Les champs suivants sont **obligatoires** :

| Champ | Option | Description | Valeurs possibles |
|-------|--------|-------------|-------------------|
| Nom | `--nom` | Nom de famille | Texte (max 100 caractères) |
| Prénoms | `--prenoms` | Prénoms | Texte (max 150 caractères) |
| Email | `--mail` | Adresse email | Email valide (unique) |
| Mot de passe | `--password` | Mot de passe | Min 8 caractères |
| Genre | `--genre` | Genre de l'auditeur | `M`, `F`, `Autre` |
| Type de dossier | `--genre-dossier` | Type d'admission | `VAP`, `Direct` |
| Pays de résidence | `--pays-residence` | Pays actuel | Texte (max 50 caractères) |

## 📝 Champs optionnels

| Champ | Option | Description |
|-------|--------|-------------|
| Téléphone | `--contact` | Numéro de téléphone |
| WhatsApp | `--whatsapp` | Numéro WhatsApp |
| Centre | `--centre` | Centre de formation |

## 🎯 Résultat

Après la création réussie, la commande affiche :

```
✅ Auditeur créé avec succès!

+-------------------+--------------------------------------+
| Champ             | Valeur                               |
+-------------------+--------------------------------------+
| ID                | 1                                    |
| Matricule         | AUD-1767349474-2827                  |
| UUID              | eba953c5-47e1-4923-b47e-bccddb987168 |
| Nom complet       | Kouassi Jean-Paul                    |
| Email             | jean.kouassi@example.com             |
| Genre             | M                                    |
| Type de dossier   | Direct                               |
| Pays de résidence | Côte d'Ivoire                        |
| Contact           | +225 07 12 34 56 78                  |
| WhatsApp          | +225 07 12 34 56 78                  |
| Centre            | Abidjan                              |
+-------------------+--------------------------------------+

🔑 Identifiants de connexion:
   Email: jean.kouassi@example.com
   Mot de passe: password123
```

## 🔐 Informations auto-générées

La commande génère automatiquement :

- **Matricule** : Format `AUD-{timestamp}-{random}` (ex: AUD-1767349474-2827)
- **UUID** : Identifiant unique universel
- **Mot de passe hashé** : Le mot de passe est automatiquement hashé avec bcrypt

## ⚠️ Erreurs courantes

### Email déjà utilisé
```
❌ Erreur lors de la création de l'auditeur:
   Cet email est déjà utilisé
```
**Solution** : Utilisez un email différent

### Mot de passe trop court
```
Erreurs de validation:
  - Le mot de passe doit contenir au moins 8 caractères
```
**Solution** : Utilisez un mot de passe d'au moins 8 caractères

### Genre invalide
```
Erreurs de validation:
  - Le genre doit être M, F ou Autre
```
**Solution** : Utilisez `M`, `F` ou `Autre`

### Type de dossier invalide
```
Erreurs de validation:
  - Le type de dossier doit être VAP ou Direct
```
**Solution** : Utilisez `VAP` ou `Direct`

## 🔍 Aide

Pour afficher l'aide de la commande :

```bash
php artisan auditeur:create --help
```

## 📌 Notes importantes

1. **Email unique** : Chaque email ne peut être utilisé qu'une seule fois
2. **Sécurité** : Les mots de passe sont automatiquement hashés
3. **Matricule** : Généré automatiquement, ne peut pas être personnalisé
4. **UUID** : Généré automatiquement pour chaque auditeur
5. **Recrutement** : Un enregistrement de recrutement est créé automatiquement via le hook du modèle

## 🎓 Cas d'utilisation

### Test rapide
Créez rapidement un auditeur de test pour vos développements :

```bash
php artisan auditeur:create \
  --nom="Test" \
  --prenoms="Utilisateur" \
  --mail="test@example.com" \
  --password="test1234" \
  --genre="M" \
  --genre-dossier="Direct" \
  --pays-residence="Test"
```

### Import en masse
Créez un script bash pour importer plusieurs auditeurs :

```bash
#!/bin/bash

# Liste d'auditeurs à créer
auditeurs=(
  "nom=Doe,prenoms=John,mail=john@example.com"
  "nom=Smith,prenoms=Jane,mail=jane@example.com"
  "nom=Brown,prenoms=Bob,mail=bob@example.com"
)

for auditeur in "${auditeurs[@]}"; do
  IFS=',' read -r -a params <<< "$auditeur"
  php artisan auditeur:create \
    --${params[0]} \
    --${params[1]} \
    --${params[2]} \
    --password="default123" \
    --genre="M" \
    --genre-dossier="Direct" \
    --pays-residence="Default"
done
```

## ✨ Avantages de la commande CLI

- ⚡ **Rapide** : Création en quelques secondes
- 🔒 **Sécurisé** : Validation automatique des données
- 📋 **Flexible** : Mode interactif ou options
- ✅ **Validation** : Erreurs claires et précises
- 🎯 **Confirmation** : Affichage des informations créées
- 🔑 **Credentials** : Affichage des identifiants de connexion

## 🔗 Voir aussi

- [Documentation Laravel Artisan](https://laravel.com/docs/artisan)
- [Gestion des auditeurs via interface web](http://localhost:8000/Dashboard/auditeur/add)
