<?php
 declare(strict_types= 1);

 namespace Mediatheque\Controller;

 use DateTimeImmutable;
 use Mediatheque\Core\View;
 use Mediatheque\Repository\EmpruntRepository;

 class EmpruntController
 {
    public function __construct(private EmpruntRepository $emprunts){}

    public function retards(): string
    {
        $aujourdhui = new DateTimeImmutable('today');

        return View::render('emprunts/retards',[
            'titre' => 'Emprunts en retard',
            'retards'=> $this->emprunts->enRetard($aujourdhui),
            'aujourdhui'=> $aujourdhui,
        ]);
    }
 }