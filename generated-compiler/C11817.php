<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11817 {
public static function f11817($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
do {
$l4 = (($l2 + 3) & 0xFFFFFFFF) & 4294967292;
$t0 = ($l4 !== $l2);
if ($t0) { break 1; }
$l5 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l4 = 0;
break 2;
} while (false);
$l4 = ($l4 - $l2) & 0xFFFFFFFF;
$l4 = (($l4 < $l3)) ? $l4 : $l3;
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l6 = 0;
$l7 = $l1 & 255;
$l8 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = (($l2 + $l6) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) === $l7);
if ($t3) { break 5; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t4 = ($l4 !== $l6);
if ($t4) { continue 1; }
break;
}
} while (false);
$l5 = ($l3 + 4294967288) & 0xFFFFFFFF;
$t5 = ($l4 > $l5);
if ($t5) { break 2; }
} while (false);
$l6 = __mul32(($l1 & 255), 16843009);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = ($l2 + $l4) & 0xFFFFFFFF;
$t6 = $l7; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l8 = (unpack('V', $__astroCompiler_M, $t6)[1]) ^ $l6;
$t7 = (($l7 + 4) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = (unpack('V', $__astroCompiler_M, $t7)[1]) ^ $l6;
$t8 = ((((((16843008 - $l8) & 0xFFFFFFFF) | $l8) & (((16843008 - $l7) & 0xFFFFFFFF) | $l7)) & 2155905152) !== 2155905152);
if ($t8) { break 2; }
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t9 = ($l4 <= $l5);
if ($t9) { continue 1; }
break;
}
} while (false);
do {
$t10 = ($l3 === $l4);
if ($t10) { break 1; }
$l6 = $l1 & 255;
$l8 = 1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t11 = (($l2 + $l4) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) !== $l6);
if ($t12) { break 1; }
$l6 = $l4;
break 4;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t13 = ($l3 !== $l4);
if ($t13) { continue 1; }
break;
}
} while (false);
$l8 = 0;
} while (false);
$t14 = $l0 + 4; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
