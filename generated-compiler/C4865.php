<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4865 {
public static function f4865($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l4 = 0;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = ($l4 === 5);
if ($t2) { break 2; }
$t3 = ($l2 === 0);
if ($t3) { break 5; }
$t4 = $l0 + 217; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = (ord($__astroCompiler_M[$t4])) & 1;
if ($t5) { break 4; }
break 5;
} while (false);
C4748::f4748($l0);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C4866::f4866($l0, unpack('V', $__astroCompiler_M, $t6)[1], $l3);
break 2;
} while (false);
C4799::f4799($l0);
} while (false);
C4749::f4749($l0);
return;
} while (false);
C4769::f4769($l0);
} while (false);
$t7 = $l0 + 398; $t8 = 1; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
C4742::f4742($l1, $l0, $l3);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
