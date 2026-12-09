<?php

class Student
{
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;

    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName  = $fullName;
        $this->gender    = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss  = $scoreCss;
        $this->scorePhp  = $scorePhp;
    }

    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    public function getAge(): int
    {
        return (int)date('Y') - $this->birthYear;
    }

    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }

    public function getRank(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 9.0) {
            return "Xuất sắc";
        } elseif ($avg >= 8.0) {
            return "Giỏi";
        } elseif ($avg >= 6.5) {
            return "Khá";
        } elseif ($avg >= 5.0) {
            return "Trung bình";
        } else {
            return "Yếu";
        }
    }

    public function getScholarship(): string
    {
        $hasLowScore = ($this->scoreHtml < 5.0) || ($this->scoreCss < 5.0) || ($this->scorePhp < 5.0);

        if ($this->getAverage() >= 8.0 && !$hasLowScore) {
            return "Đạt";
        }
        return "Không đạt";
    }


    public function showInfo(): void
    {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($this->studentId) . "</td>";
    echo "<td>" . htmlspecialchars($this->fullName) . "</td>";
    echo "<td>" . htmlspecialchars($this->gender) . "</td>";
    echo "<td>" . (int)$this->birthYear . "</td>";
    echo "<td>" . $this->getAge() . "</td>";
    echo "<td>" . htmlspecialchars((string)$this->scoreHtml) . "</td>";
    echo "<td>" . htmlspecialchars((string)$this->scoreCss) . "</td>";
    echo "<td>" . htmlspecialchars((string)$this->scorePhp) . "</td>";
    echo "<td>" . htmlspecialchars((string)$this->getTotalScore()) . "</td>";
    echo "<td>" . htmlspecialchars($this->getRank()) . "</td>";
    echo "<td>" . htmlspecialchars($this->getScholarship()) . "</td>";
    echo "</tr>";
    }
}