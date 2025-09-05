<?php
    //issets
    if(isset($_GET['dir'])){
        $nvelement = $_GET['dir'];
        $nvcontaint = scandir(realpath($nvelement));
        foreach($nvcontaint as $elements){
            if($elements == "." || $elements == ".."){
                continue;
            }elseif(is_dir($nvelement."/".$elements)){
                echo<<<html
                <li><a href = "index.php?dir=$nvelement/$elements">$elements</a></li>
                html;
            }else{
                echo<<<html
                <li>$elements</li>
                html;
            }  
        }
        //lien retour
        $return = realpath(dirname($nvelement));
        if($return != __DIR__){
            echo<<<html
            <a href = "index.php?dir=$return">retour</a>
            html;
        }else{
            echo<<<html
            <a href = "index.php?">retour</a>
            html;
        }

        
        //lien maison
        echo<<<html
            <a href = "index.php">revenir</a>
        html;


    }else{
        $content = scandir(__DIR__);
        echo"<ul>";
        foreach($content as $element){
            if($element == "." || $element == ".."){
                continue;
            }elseif(is_dir($element)){
                echo<<<html
                <li><a href = "index.php?dir=$element">$element</a></li>
                html;
            }else{
                echo<<<html
                <li>$element</li>
                html;
            }  
        }
        echo"<ul>";
    }

?>