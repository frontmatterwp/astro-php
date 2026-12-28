<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11647 {
public static function f11647($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$t0 = __import_wasi_snapshot_preview1_environ_get($l0, $l1);
return $t0 & 65535;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
