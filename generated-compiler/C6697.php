<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6697 {
public static function f6697($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 1);
if ($t2) { break 1; }
$t3 = $l2 & 1;
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = $l2 & 1;
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C6712::f6712(unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
$s0 = $t7;
return $s0;
} while (false);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = C6287::f6287(((unpack('V', $__astroCompiler_M, $t8)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t9)[1]) + 8) & 0xFFFFFFFF);
$s0 = $t10;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
