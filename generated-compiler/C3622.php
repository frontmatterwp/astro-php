<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3622 {
public static function f3622($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3612::f3612($l1, $l0);
C3604::f3604($l0);
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('P', $__astroCompiler_M, $t0)[1];
$t1 = (($l4 & 256) !== 0);
if ($t1) { break 1; }
do {
$l3 = ($l4 & 0xFFFFFFFF);
$t2 = (($l3 & 255) === 43);
if ($t2) { break 1; }
$t3 = C3619::f3619($l3);
$l2 = $t3;
break 2;
} while (false);
C3604::f3604($l0);
do {
do {
$t4 = $l0 + 296; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l3 = ord($__astroCompiler_M[$t4]);
$t5 = ($l3 + 4294967197) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 3; } elseif ($t5 === 4) { break 2; } else { break 1; }
} while (false);
$t6 = ($l3 !== 134);
if ($t6) { break 2; }
} while (false);
$l2 = 1;
} while (false);
C3614::f3614($l0, $l1);
$__astroCompiler_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
