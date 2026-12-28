<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9148 {
public static function f9148($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ((__s32($l3) > __s32(2))) ? (($l3 + 4294967293) & 0xFFFFFFFF) : 1;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
C10191::f10191($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
return;
} while (false);
C8773::f8773($l0, $l1, $l2);
return;
} while (false);
C10169::f10169($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
