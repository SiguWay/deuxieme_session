Nom: LAMBERT
Prenom: Simon

1) J'ai créer le repo sur github img/creation_repo.png

2)
git init
git config  user.name "simon"
git config  user.email "lambertsimon26032007@gmail.com"
git remote add origin "url du depot"

3)
git add .
git commit -m "premier commit"
git branch --> renvoie * master
git push -u origin master

4)
git switch master
git branch uc-formulaire
git switch uc-formulaire
git add .
git commit -m ""
git push -u origin uc-formulaire

5)
git switch uc-formulaire
git branch uc-calcul
git switch uc-calcul
git add .
git commit -m ""
git push -u origin uc-calcul
Pull request img/compare_pull.png
Creation du pull requests img/create_pull.png

6)
Creation à la racine les dossiers .github/workflows/test.yml
Creation à la racine le fichier ".gitinore"
Initialisation de composer à la racine pour installer PHPUnit "composer require --dev phpunit/phpunit"
git switch uc-formulaire
git add .
git commit -m ""
git push -u origin uc-formulaire
