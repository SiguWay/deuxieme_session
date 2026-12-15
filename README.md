**Nom:** LAMBERT  
**Prenom:** Simon

## 1) J'ai créer le repo sur github
![creation_repo](img/creation_repo.png)

## 2)
```bash
git init
git config  user.name "simon"
git config  user.email "lambertsimon26032007@gmail.com"
git remote add origin "url du depot"
```

## 3)
```bash
git add .
git commit -m "premier commit"
git branch --> renvoie * master
git push -u origin master
```

## 4)
```bash
git switch master
git branch uc-formulaire
git switch uc-formulaire
git add .
git commit -m ""
git push -u origin uc-formulaire
```

## 5)
```bash
git switch uc-formulaire
git branch uc-calcul
git switch uc-calcul
git add .
git commit -m ""
git push -u origin uc-calcul
```
Pull request  
![compare_pull](img/compare_pull.png)

Creation du pull requests  
![create_pull](img/create_pull.png)

## 6)
* Creation à la racine les dossiers `.github/workflows/test.yml`
```bash
name: Tests Unitaires

on:
  push:
    branches:
      - uc-formulaire

jobs:
  tests:
    runs-on: ubuntu-latest

    steps:
      - uses: actions/checkout@v4
      - run: composer install --no-interaction
      - run: ./vendor/bin/phpunit test

```
* Creation à la racine le fichier `.gitignore`
```bash
/vendor/
.phpunit.result.cache

```
* Initialisation de composer à la racine pour installer PHPUnit `composer require --dev phpunit/phpunit`

```bash
git switch uc-formulaire
git add .
git commit -m ""
git push -u origin uc-formulaire

```
test github actions  
![test_actions](img/test_actions.png)
