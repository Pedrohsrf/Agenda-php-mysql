<?php

include_once("templates/Header.php");

?>
    <h1 class="type">Testando agenda</h1>

    <div class="container">
        <?php if(isset($printMsg) && $printMsg != ''):?>
        <p id="msg"> <?= $printMsg ?> </p>
        <?php endif ?>
        <h1 id="main-title">Minha Agenda</h1>
        <?php if(count($contacts) > 0):?>
            <table id="table" class="contacts-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Telefone</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($contacts as $contact): ?>
                        <tr>
                            <td scope="row"> <?= $contact["id"]?> </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            <?php else: ?>
            <p id="empty-list-text">Ainda não há contatos não sua agenda, <a href="<?= $BASE_URL ?>/create.php">Clique aqui para adicionar</a>!</p>


                
            <?php endif ?>

    </div>


    

<?php
    
include_once("templates/Footer.php");
?>
