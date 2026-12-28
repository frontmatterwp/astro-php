<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4879 {
public static function f4879($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
C4745::f4745($l1);
$t3 = $l0 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l0 + 44; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$l5 = ($l3 + $l4) & 0xFFFFFFFF;
$t5 = $l1 + 401; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l6 = ord($__astroCompiler_M[$t5]);
$l0 = $l3;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l0 === $l5);
if ($t6) { break 2; }
$l7 = ($l0 + 1) & 0xFFFFFFFF;
do {
do {
$t7 = $l0; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l8 = ord($__astroCompiler_M[$t7]);
$t8 = ($l8 === 92);
if ($t8) { break 1; }
$t9 = ($l8 === 34);
if ($t9) { break 2; }
$l0 = $l7;
$t10 = ($l8 !== 39);
if ($t10) { continue 3; }
$l6 = 34;
break 4;
} while (false);
$l0 = (($l7 === $l5)) ? $l7 : (($l0 + 2) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$l6 = 39;
} while (false);
$l0 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l0, $l6);
C5201::f5201($l0, $l3, $l4);
C4747::f4747($l0, $l6);
C4747::f4747($l0, 59);
C4749::f4749($l1);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
