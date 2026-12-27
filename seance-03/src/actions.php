<?php

function action_liste()
{
    echo "action_liste";
}

function action_accueil()
{
    echo "accueil";
}

function action_detail(int $id)
{
    echo "detail avec id = " . $id;
}

function action_formulaire()
{
    echo "form ";
}

function action_enregistrer()
{
    echo "enregistrer";
}
function action_retour(int $id)
{
    echo "retour";
}
