<?php

class DefaultController extends AbstractController
{
    public function index() : void
    {
        $this->render("index", []);
        $manager = new UserManager();
        $user4 = new User("Alex", "Ferguson", "siralex@united.com", "ManchesterIsRed", "2026-03-05 10:33:01.000000");
        // $user4 = $manager->create($user4);
        $user4->setFirstName("Sir Alex");
        var_dump($user4);
        $manager->update($user4);
        $manager->delete($user4);
        
    }
}