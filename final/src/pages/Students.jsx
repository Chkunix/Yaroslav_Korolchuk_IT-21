import { useEffect, useState } from "react";
import StudentList from "../components/StudentList";

function Students() {
  const [students, setStudents] = useState([]);

  useEffect(() => {
    fetch("http://localhost:3001/students")
      .then((res) => res.json())
      .then((data) => setStudents(data));
  }, []);

  const deleteStudent = async (id) => {
    await fetch(
      `http://localhost:3001/students/${id}`,
      {
        method: "DELETE",
      }
    );

    setStudents(
      students.filter(
        (student) => student.id !== id
      )
    );
  };

  return (
    <>
      <h2>Students</h2>

      <StudentList
        students={students}
        onDelete={deleteStudent}
      />
    </>
  );
}

export default Students;