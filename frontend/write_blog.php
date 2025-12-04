<!DOCTYPE html>
<html lang="en">
 
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="assets/summernote.min.css" rel="stylesheet">
     <?php
       include __DIR__.'/../backend/config.php';
       if(isset($_POST['submit'])){
        $topic =$_POST['topic'];
        $content = $_POST['content'];
      $sql="insert into blog_content(topic,content)
      values('$topic','$content')";
      mysqli_query($conn, $sql);
    }
    ?>
  </head>
  <body>
    <form method="POST" action="">
      <input type="text"  name="topic"/>
      </br>
      <textarea id="editor1" name="content">  </textarea>
      <button type="submit" name="submit">submit</button>
    
    </form>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <script src="assets/summernote.min.js"></script>
   
    <script>
       $(document).ready(function() {
       $('#editor1').summernote({
        height: 300,
        minHeight: null,
        maxHeight: null,
        focus: true
         });
        
      });
    </script>
  </body>
</html>
