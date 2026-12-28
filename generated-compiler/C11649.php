<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11649 {
public static function f11649($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$t0 = __import_wasi_snapshot_preview1_clock_time_get($l0, $l1, $l2);
return $t0 & 65535;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
