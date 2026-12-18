
# COMPETENCE (
    #id_competence,(PK)
    nom,
    description,
    image,
    id_profil* (FK)
)

# PROJET (
    #id_projet,(PK)
    nom,
    description,
    categorie,
    type,
    image,
    id_profil* (FK)
)