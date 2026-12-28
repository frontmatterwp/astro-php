<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11650 {
public static function f11650($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
$t0 = __import_wasi_snapshot_preview1_fd_write($l0, $l1, $l2, $l3);
return $t0 & 65535;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
