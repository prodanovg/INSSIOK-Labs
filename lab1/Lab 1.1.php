<?php


enum Specialization: string
{
    case FAMILY_MEDICINE = 'FAMILY_MEDICINE';
    case CARDIOLOGY = 'CARDIOLOGY';
    case NEUROLOGY = 'NEUROLOGY';
    case RADIOLOGY = 'RADIOLOGY';
}


class Patient
{
    public int $id;
    public string $name;
    public array $medicalHistory = [];

    public array $treatmentHistory = [];

    public function getMedicalHistory(): array
    {
        return $this->medicalHistory;
    }

    public function getTreatmentHistory(): array
    {
        return $this->treatmentHistory;
    }

    /**
     * @param int $id
     * @param string $name
     * @param array $medicalHistory
     * @param array $treatmentHistory
     */
    public function __construct(int $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;

    }

    public function addDiagnose(string $diagnosis)
    {
        array_push($this->medicalHistory, $diagnosis);
    }

    public function print()
    {
        echo $this->id, $this->name, "\n";
    }

    public function addTreatment(string $diagnosis)
    {
        array_push($this->treatmentHistory, $diagnosis);
    }
}

trait Treatable
{
    public function diagnose(Patient $patient, string $diagnosis)
    {
        $patient->addDiagnose($diagnosis);
    }
}

abstract class Doctor
{

    public string $id;
    public Specialization $specialization;
    public int $experience;

    protected array $patients = [];

    public string $name;

    /**
     * @param string $id
     * @param Specialization $specialization
     * @param int $experience
     * @param array $patients
     */
    public function __construct(string $id, string $name, int $experience, Specialization $specialization)
    {
        $this->id = $id;
        $this->specialization = $specialization;
        $this->experience = $experience;
        $this->name = $name;
    }

    public function getPatients(): array
    {
        return $this->patients;
    }

    public function printPatients()
    {
        foreach ($this->patients as $patient) {
            $patient->print();
        }
    }

    public function addPatient(Patient $patient): void
    {
        $this->patients[$patient->id] = $patient;
    }

    public function getSpecialization(): Specialization
    {
        return $this->specialization;
    }

    public function setSpecialization(Specialization $specialization): void
    {
        $this->specialization = $specialization;
    }

}

class FamilyDoctor extends Doctor
{
    use Treatable;

    private Specialization $type2 = Specialization::FAMILY_MEDICINE;


    public function __construct(string $id, string $name, int $experience)
    {
        parent::__construct($id, $name, $experience, $this->type2);
    }

    public function addPatient(Patient $patient): void
    {
        parent::addPatient($patient);
    }

    public function refer(Patient $patient, array $doctors, Specialization $specialization): Doctor
    {

        $maxExperience = -1;
        $maxDoctor = null;
        foreach ($doctors as $doctor) {
            if ($doctor->specialization === $specialization) {
                if ($doctor->experience >= $maxExperience) {
                    $maxExperience = $doctor->experience;
                    $maxDoctor = $doctor;
                }
            }
        }
        $maxDoctor->addPatient($patient);

        return $maxDoctor;

    }

}

class Specialist extends Doctor
{
    use Treatable;

    public function __construct(string $id, string $name, int $experience, Specialization $specialization)
    {
        parent::__construct($id, $name, $experience, $specialization);
    }

    public function treatPatient(Patient $patient, string $treatment)
    {
        $patient->addTreatment($treatment);
        unset($this->patients[$patient->id]);

    }
}


// Create patients
$john = new Patient(1, "John Doe");
$jane = new Patient(2, "Jane Smith");

// Create doctors
$familyDoctor = new FamilyDoctor("D001", "Dr. Brown", 12);
$cardiologist1 = new Specialist("D002", "Dr. Heart", 8, Specialization::CARDIOLOGY);
$cardiologist2 = new Specialist("D003", "Dr. Pulse", 15, Specialization::CARDIOLOGY);
$neurologist = new Specialist("D004", "Dr. Brain", 10, Specialization::NEUROLOGY);

// Add patient to family doctor
$familyDoctor->addPatient($john);
$familyDoctor->diagnose($john, 'High blood pressure');
// Print before referral
$familyDoctor->printPatients();

// Refer John to cardiologist (most experienced one)
$treatingDoctor = $familyDoctor->refer($john, [$cardiologist1, $cardiologist2, $neurologist], Specialization::CARDIOLOGY);
echo "Referred patient with id $john->id to doctor $treatingDoctor->name\n";

// Refer the same patient again (should return that patient is already referred)
$treatingDoctor = $familyDoctor->refer($john, [$cardiologist1, $cardiologist2, $neurologist], Specialization::CARDIOLOGY);

$treatingDoctor->printPatients();

if ($treatingDoctor instanceof Specialist) {
    $treatingDoctor->treatPatient($john, 'Beta-blockers');
}

// Print specialists’ patients after referral
$treatingDoctor->printPatients();

// Show John’s medical history
echo "\nMedical history of {$john->name}:\n";
foreach ($john->getMedicalHistory() as $record) {
    echo "- $record\n";
}