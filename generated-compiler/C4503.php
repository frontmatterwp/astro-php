<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4503 {
public static function f4503($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 152;
$l2 = 152;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 === (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 2; }
do {
do {
do {
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l4 = ord($__astroCompiler_M[$t3]);
$t4 = (($l4 & 248) !== 48);
if ($t4) { break 1; }
$l3 = $l1;
$l5 = $l2;
break 2;
} while (false);
$l3 = 149;
$l5 = 149;
$t5 = (($l4 & 254) !== 56);
if ($t5) { break 2; }
} while (false);
$t6 = C3776::f3776($l0);
$l1 = $l3;
$l2 = $l5;
continue 2;
} while (false);
break;
}
do {
do {
$t7 = ($l4 === 46);
if ($t7) { break 1; }
$t8 = ($l4 === 101);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = (($l1 & 255) !== 149);
if ($t9) { break 2; }
$t10 = C3776::f3776($l0);
$t11 = C4504::f4504($l0);
$s0 = $t11;
return $s0;
} while (false);
$t12 = (($l1 & 255) !== 149);
if ($t12) { break 1; }
$t13 = C3776::f3776($l0);
$t14 = C4502::f4502($l0);
$s0 = $t14;
return $s0;
} while (false);
$t15 = C4500::f4500($l0, $l2);
return $t15;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
