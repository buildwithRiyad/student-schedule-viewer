<?php require_once "views/layouts/header.php"; ?>

<style>
    /* Container */
    .container {
        max-width: 900px;
        margin: 50px auto;
        padding: 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    /* Heading */
    .container h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 25px;
        font-weight: 700;
        font-size: 1.8rem;
    }

    .highlight {
        color: #4e73df;
    }

    /* Add Student Button */
    .btn-add {
        display: inline-block;
        padding: 10px 20px;
        background: #1cc88a;
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        transition: background-color 0.3s ease;
        box-shadow: 0 4px 8px rgba(28, 200, 138, 0.4);
    }
    .btn-add:hover {
        background: #17a673;
        box-shadow: 0 6px 12px rgba(23, 166, 115, 0.6);
    }

    .header-actions {
        text-align: right;
        margin-bottom: 20px;
    }

    /* Table */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
        font-size: 1rem;
        color: #34495e;
    }

    thead tr {
        background: #4e73df;
        color: #fff;
        text-align: left;
        border-radius: 8px;
    }

    thead th {
        padding: 15px 20px;
        font-weight: 600;
        user-select: none;
    }

    tbody tr {
        background: #f8f9fc;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
        border-radius: 6px;
    }

    tbody tr:hover {
        background: #e0e7ff;
        box-shadow: 0 4px 12px rgba(78, 115, 223, 0.3);
    }

    tbody td {
        padding: 15px 20px;
        vertical-align: middle;
    }

    /* Delete Button */
    .btn-delete {
        padding: 7px 14px;
        background: #e74a3b;
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        transition: background-color 0.3s ease;
        box-shadow: 0 3px 8px rgba(231, 74, 59, 0.4);
    }
    .btn-delete:hover {
        background: #c0392b;
        box-shadow: 0 5px 14px rgba(192, 57, 43, 0.6);
    }

    /* Responsive */
    @media (max-width: 600px) {
        .container {
            margin: 20px 15px;
            padding: 15px;
        }
        thead tr {
            display: none; /* Hide table header on small screens */
        }
        tbody tr {
            display: block;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 15px;
        }
        tbody td {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        tbody td:last-child {
            border-bottom: none;
        }
        tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: #4e73df;
            flex-basis: 40%;
        }
        .header-actions {
            text-align: center;
            margin-bottom: 25px;
        }
    }
</style>

<div class="container">

    <h2>
        Students Enrolled in <span class="highlight"><?php echo htmlspecialchars($course['name']); ?></span>
    </h2>

    <div class="header-actions">
        <a href="index.php?controller=teacher&action=enrollStudentForm&course_id=<?php echo $course['id']; ?>" class="btn-add">
            + Add Student
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($students)): ?>
                <?php $i = 1; ?>
                <?php foreach($students as $s): ?>
                <tr>
                    <td data-label="#"><?php echo $i++; ?></td>
                    <td data-label="Name"><?php echo htmlspecialchars($s['full_name']); ?></td>
                    <td data-label="Email"><?php echo htmlspecialchars($s['email']); ?></td>
                    <td data-label="Department"><?php echo htmlspecialchars($s['department']); ?></td>
                    <td data-label="Action">
                        <a href="index.php?controller=teacher&action=deleteEnrollment&course_id=<?php echo $course['id']; ?>&student_id=<?php echo $s['id']; ?>" 
                           onclick="return confirm('Are you sure you want to unenroll this student?');"
                           class="btn-delete">
                            Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:20px; color:#7f8c8d; font-style: italic;">
                        No students enrolled yet.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?php require_once "views/layouts/footer.php"; ?>
