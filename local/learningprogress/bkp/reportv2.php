<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Path Dashboard</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
</head>
<body>
    <h1>Learning Path Dashboard</h1>

    <form id="filter-form">
        <label for="modality_name">Modality Name:</label>
        <select id="modality_name" name="modality_name">
            <option value="VL">VL</option>
            <!-- Add more options as necessary -->
        </select>

        <label for="system_config_name">System Config Name:</label>
        <select id="system_config_name" name="system_config_name">
            <option value="Alph_830_850">Alph_830_850</option>
            <!-- Add more options as necessary -->
        </select>

        <label for="role_name">Role Name:</label>
        <select id="role_name" name="role_name">
            <option value="Modality Specialist">Modality Specialist</option>
            <!-- Add more options as necessary -->
        </select>

        <button type="submit">Filter</button>
    </form>

    <h2>Results</h2>
    <table id="results-table" class="display">
        <thead>
            <tr>
                <th>Modality Name</th>
                <th>System Config Name</th>
                <th>System General Name</th>
                <th>Role</th>
                <th>Learning Path</th>
                <th>Assigned On</th>
                <th>CE</th>
                <th>Total Courses in Path</th>
                <th>Completed Courses</th>
                <th>Completion Percentage</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

    <script>
        $(document).ready(function() {
            $('#results-table').DataTable();

            // Handle form submission
            $('#filter-form').on('submit', function(event) {
                event.preventDefault();

                var modality_name = $('#modality_name').val();
                var system_config_name = $('#system_config_name').val();
                var role_name = $('#role_name').val();

                $.ajax({
                    url: 'get_learning_path_data.php',
                    type: 'POST',
                    data: {
                        modality_name: modality_name,
                        system_config_name: system_config_name,
                        role_name: role_name
                    },
                    success: function(response) {
                        var table = $('#results-table').DataTable();
                        table.clear().draw();

                        var data = JSON.parse(response);
                        data.forEach(function(row) {
                            table.row.add([
                                row.modality_name,
                                row.system_config_name,
                                row.system_general_name,
                                row.role,
                                row.learningpath,
                                row.assigned_on,
                                row.ce,
                                row.total_courses_in_path,
                                row.completed_courses,
                                row.completion_percentage
                            ]).draw(false);
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>
