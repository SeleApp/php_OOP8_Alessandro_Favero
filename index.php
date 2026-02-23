<?php

trait Calculator
{
	public function sum($a, $b)
	{
		return $a + $b;
	}

	public function sub($a, $b)
	{
		return $a - $b;
	}

	public function mul($a, $b)
	{
		return $a * $b;
	}

	public function div($a, $b)
	{
		return $a / $b;
	}

	public function sqr($a)
	{
		return sqrt($a);
	}
}

class Rettangolo
{
	use Calculator;

	private $b;
	private $h;

	public function __construct($b, $h)
	{
		$this->b = $b;
		$this->h = $h;
	}

	public function area()
	{
		return $this->mul($this->b, $this->h);
	}

	public function perimetro()
	{
		return $this->sum(
			$this->mul(2, $this->b),
			$this->mul(2, $this->h)
		);
	}

	public function diagonale()
	{
		return $this->sqr(
			$this->sum(
				$this->mul($this->h, $this->h),
				$this->mul($this->b, $this->b)
			)
		);
	}
}

$rettangolo = new Rettangolo(10, 5);

echo 'Area: ' . $rettangolo->area() . PHP_EOL;
echo 'Perimetro: ' . $rettangolo->perimetro() . PHP_EOL;
echo 'Diagonale: ' . $rettangolo->diagonale() . PHP_EOL;
