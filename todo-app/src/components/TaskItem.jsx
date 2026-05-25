function TaskItem({ task, completeTask, deleteTask }) {
  return (
    <div>
      <span
        style={{
          textDecoration: task.completed
            ? "line-through"
            : "none",
        }}
      >
        {task.title}
      </span>

      <button onClick={() => completeTask(task.id)}>
        Виконано
      </button>

      <button onClick={() => deleteTask(task.id)}>
        Видалити
      </button>
    </div>
  );
}

export default TaskItem;