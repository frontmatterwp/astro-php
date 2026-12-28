<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6177 {
public static function f6177($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l1 = 0;
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 4; }
} while (false);
$l1 = 1;
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 64; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) > 1);
if ($t4) { break 3; }
$t5 = $l0 + 52; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 0);
if ($t6) { break 3; }
$t7 = $l0 + 67; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l1 = ord($__astroCompiler_M[$t7]);
break 3;
} while (false);
$t8 = $l0 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 98; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10) { break 1; }
$t11 = $l1 + 97; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l1 = ord($__astroCompiler_M[$t11]);
break 2;
} while (false);
$l1 = 1;
} while (false);
return $l1 & 1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
