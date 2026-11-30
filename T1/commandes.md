# Verification de l'environnement MySQL & Workbench

## 1. Informations du service Windows MySQL

- **Nom du SGBDR :** MySQL Server
- **Mode d'execution :** Service Windows natif
- **Hote :** 127.0.0.1 (localhost)
- **Port d'ecoute :** 3306
- **Utilisateur administrateur :** root
- **Mot de passe configure :** Configure lors de l'installation
- **Client d'administration :** MySQL Workbench

## 2. Requete de diagnostic executee

```sql
SELECT VERSION();
```

## 3. Resultat obtenu

- Connexion etablie avec succes depuis MySQL Workbench.
- La requete `SELECT VERSION();` a ete executee sans erreur.
- Le serveur MySQL repond correctement aux requetes SQL.