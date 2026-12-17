## 1. Commandes Git

### 1.1. Afficher l'historique complet

**Commande :**
```bash
git log
```

**Exemple de résultat :**
```
commit cdcf4aba46744f9603f7d33e6fee46c2d75c6a15 (HEAD -> main, origin/main, origin/HEAD)
Author: Mohamed <x1man10m@gmail.com>
Date:   Thu Dec 17 14:22:28 2026 +0000
T11

commit bd8c91625d13e1e061f5ffed8ebb7c9f4d924852
Author: Mohamed <x1man10m@gmail.com>
Date:   Thu Dec 17 13:00:35 2026 +0000
T10

Author: Mohamed <x1man10m@gmail.com>
Date:   Wed Dec 16 16:42:15 2026 +0000
T9
```

### 1.2. Afficher l'historique en une seule ligne

**Commande :**
```bash
git log --oneline
```

**Exemple de résultat :**
```
cdcf4ab (HEAD -> main, origin/main, origin/HEAD) T11
f108200 T11
bd8c916 T10
449111f T9
```

### 1.3. Afficher les trois derniers commits

**Commande :**
```bash
git log -n 3 --oneline
```

**Exemple de résultat :**
```
cdcf4ab (HEAD -> main, origin/main, origin/HEAD) T11
f108200 T11
bd8c916 T10
```

### 1.4. Quitter l'affichage de l'historique

**Touche :**
```
q
```

**Rôle :** Quitter le lecteur de l'historique et revenir au terminal.

## 2. Informations d'un commit

- **Hash :** Identifiant unique du commit.
- **Author :** Nom et adresse e-mail de l'auteur.
- **Date :** Date et heure du commit.
- **Message :** Description de la modification enregistrée.