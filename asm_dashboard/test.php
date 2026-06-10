<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Data-ID Click Demo</title>
  <!-- 1) Load jQuery FIRST -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"
          integrity="sha256-/xUj+3OJ+Y2I2eROlpaeeF6bW8qC5AJ5c5aU1AnjC6I="
          crossorigin="anonymous"></script>
</head>
<body>

  <table>
    <tr>
      <td data-id="row42">Click me (ID=42)</td>
      <td data-id="row99">Click me (ID=99)</td>
    </tr>
  </table>

  <div id="detailsSection"></div>

  <!-- 2) Then your script -->
  <script>
    $(function() {
      $(document).on('click', 'td[data-id]', function() {
        var dataId = $(this).data('id');
        // simulate a click on the element that has id="row42" etc.
        $('#' + dataId).trigger('click');

        // show something
        $('#detailsSection').text('You clicked data-id: ' + dataId);
      });

      // for demo: create elements to be “clicked”
      $('<button id="row42">Button 42</button>')
        .appendTo('body')
        .on('click', function(){ alert('Button 42 clicked!'); });

      $('<button id="row99">Button 99</button>')
        .appendTo('body')
        .on('click', function(){ alert('Button 99 clicked!'); });
    });
  </script>

</body>
</html>
