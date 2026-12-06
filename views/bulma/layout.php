<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Jaxon DbAdmin</title>

<?php $queryEditor = query_editor(); ?>
<?php if ($queryEditor === 'cm'): ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/6.65.7/codemirror.min.css" integrity="sha512-uf06llspW44/LZpHzHT6qBOIVODjWtv4MxCricRxkzvopAlSWnTf6hpZTFxuuZcuNE9CBQhqE0Seu1CoRk84nQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<?php endif ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/purecss@3.0.0/build/pure-min.css" integrity="sha384-X38yfunGUhNzHpBaEBsWLO+A0HDYOQi8ufWDkZ0k9e0eXz/tH3II7uKZ9msv++Ls" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/purecss@3.0.0/build/grids-responsive-min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="stylesheet" href="/bulma/badge.min.css">
    <link rel="stylesheet" href="/bulma/checkbox.min.css">
    <link rel="stylesheet" href="/bulma/radio.min.css">
    <link rel="stylesheet" href="/bulma/switch.min.css">
    <link rel="stylesheet" href="/bulma/styles.css">
    <style>
      html {
        font-size: 14px;
      }
      header.modal-card-head, section.modal-card-body, footer.modal-card-foot {
        padding: 1rem;
      }
      @media screen and (min-width: 769px) {
        #bulma-modal-container .modal-card, #bulma-modal-container .modal-content {
          width: 700px;
        }
      }
    </style>

    <link rel="stylesheet" href="/dbadmin/dbadmin-0.16.0.css">

    <?= $this->htmlHeader ?>

  </head>

  <body>
    <div style="padding-top: 5px;">
      <div id="app">
        <?= $this->pageContent ?>
      </div>
    </div>

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.0/dist/jquery.min.js"></script>

<?php if ($queryEditor === 'ace'): ?>
    <script src="https://cdn.jsdelivr.net/npm/ace-builds@1.44.0/src-noconflict/ace.js" type="text/javascript" charset="utf-8"></script>
    <script src="https://cdn.jsdelivr.net/npm/ace-builds@1.44.0/src-noconflict/ext-language_tools.js" type="text/javascript" charset="utf-8"></script>
    <script src="https://cdn.jsdelivr.net/npm/ace-builds@1.44.0/src-noconflict/mode-sql.js" type="text/javascript" charset="utf-8"></script>
    <script src="https://cdn.jsdelivr.net/npm/ace-builds@1.44.0/src-noconflict/mode-pgsql.js" type="text/javascript" charset="utf-8"></script>
    <script src="https://cdn.jsdelivr.net/npm/ace-builds@1.44.0/src-noconflict/mode-mysql.js" type="text/javascript" charset="utf-8"></script>
<?php endif ?>

    <?= $this->htmlFooter ?>

    <script src="/bulma/scripts.js"></script>
    <script src="/dbadmin/dbadmin-0.16.0.js"></script>
<?php if ($queryEditor !== ''): ?>
    <script src="/dbadmin/<?= $queryEditor ?>.js"></script>
<?php endif ?>
  </body>
</html>
