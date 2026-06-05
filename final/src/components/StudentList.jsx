import StudentCard from "./StudentCard";

function StudentList({ students, onDelete }) {
  return (
    <>
      {students.map((student) => (
        <StudentCard
          key={student.id}
          student={student}
          onDelete={onDelete}
        />
      ))}
    </>
  );
}

export default StudentList;