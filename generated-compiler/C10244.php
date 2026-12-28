<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10244 {
public static function f10244($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$l4 = (int)(($l3 === 4294967294));
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 ^ ((int)(($l5 === 4294967294)));
if ($t2) { break 1; }
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((int)(($l4 === 4294967294))) ^ ((int)(((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967294)));
if ($t6) { break 2; }
do {
$t7 = ($l4 !== 4294967294);
if ($t7) { break 1; }
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$s0 = (int)(((ord($__astroCompiler_M[$t8])) === (ord($__astroCompiler_M[$t9]))));
return $s0;
} while (false);
$t10 = C11093::f11093(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$s0 = $t10;
return $s0;
} while (false);
$t11 = ((int)(($l3 === 4294967295))) ^ ((int)(($l5 === 4294967295)));
if ($t11) { break 1; }
do {
$t12 = ($l3 !== 4294967295);
if ($t12) { break 1; }
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$s0 = (int)(((ord($__astroCompiler_M[$t13])) === (ord($__astroCompiler_M[$t14]))));
return $s0;
} while (false);
$t15 = C10103::f10103($l0, $l1);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = C10103::f10103(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t17;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
