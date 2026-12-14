<?php

namespace App\Services;

use App\Contracts\Dao\TaskDaoInterface;
use App\Contracts\Services\TaskServiceInterface;

class TaskService implements TaskServiceInterface
{
    private TaskDaoInterface $taskDao;

    public function __construct(TaskDaoInterface $taskDao)
    {
        $this->taskDao = $taskDao;
    }

    public function all()
    {
        return $this->taskDao->all();
    }

    public function find($id)
    {
        return $this->taskDao->find($id);
    }

    public function create(array $data)
    {
        $this->taskDao->create($data);
    }

    public function update($id, array $data)
    {
        $this->taskDao->update($id, $data);
    }

    public function delete($id)
    {
        $this->taskDao->delete($id);
    }
}
