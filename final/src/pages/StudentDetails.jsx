import { useEffect, useState } from "react";
import { useParams } from "react-router-dom";

function StudentDetails() {
  const { id } = useParams();

  const [student, setStudent] = useState(null);

  useEffect(() => {
    fetch(`http://localhost:3001/students/${id}`)
      .then((res) => res.json())
      .then((data) => setStudent(data));
  }, [id]);

  if (!student) {
    return <p>Завантаження...</p>;
  }

  return (
    <>
      <h2>
        {student.firstName} {student.lastName}
      </h2>

      <p>Група: {student.group}</p>
      <p>Вік: {student.age}</p>
    </>
  );
}

export default StudentDetails;