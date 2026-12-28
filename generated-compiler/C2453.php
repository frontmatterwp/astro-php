<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2453 {
public static function f2453($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = 5;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 8; } elseif ($t1 === 1) { break 8; } elseif ($t1 === 2) { break 8; } elseif ($t1 === 3) { break 8; } elseif ($t1 === 4) { break 8; } elseif ($t1 === 5) { break 8; } elseif ($t1 === 6) { break 8; } elseif ($t1 === 7) { break 8; } elseif ($t1 === 8) { break 1; } elseif ($t1 === 9) { break 2; } elseif ($t1 === 10) { break 2; } elseif ($t1 === 11) { break 2; } elseif ($t1 === 12) { break 2; } elseif ($t1 === 13) { break 2; } elseif ($t1 === 14) { break 2; } elseif ($t1 === 15) { break 2; } elseif ($t1 === 16) { break 3; } elseif ($t1 === 17) { break 2; } elseif ($t1 === 18) { break 2; } elseif ($t1 === 19) { break 2; } elseif ($t1 === 20) { break 8; } elseif ($t1 === 21) { break 8; } else { break 8; }
} while (false);
$t2 = C2454::f2454(($l0 + 8) & 0xFFFFFFFF, $l1);
$l2 = $t2;
$t3 = C2454::f2454(($l0 + 16) & 0xFFFFFFFF, $l1);
$l1 = $t3;
$l0 = 4;
$l3 = $l2 & 255;
$t4 = ($l3 === 4);
if ($t4) { break 5; }
$l1 = $l1 & 255;
$t5 = ($l1 === 4);
if ($t5) { break 5; }
$l0 = 3;
$l2 = 7;
$t6 = (((__shru64(144678138046054400, ((($l3 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF)) & 3;
if ($t6 === 0) { break 4; } elseif ($t6 === 1) { break 3; } else { break 7; }
} while (false);
$t7 = C2455::f2455(($l0 + 8) & 0xFFFFFFFF, $l1);
$l3 = $t7;
$t8 = C2455::f2455(($l0 + 16) & 0xFFFFFFFF, $l1);
$l0 = $t8;
$l2 = 2;
$l1 = $l3 & 255;
$t9 = ($l1 === 0);
if ($t9) { break 6; }
$l0 = $l0 & 255;
$t10 = ($l0 === 0);
if ($t10) { break 6; }
$t11 = ($l1 !== 1);
if ($t11) { break 5; }
$s0 = 3;
return $s0;
} while (false);
$s0 = 2;
return $s0;
} while (false);
$t12 = ($l1 === 3);
if ($t12) { break 2; }
break 4;
} while (false);
$l0 = 2;
$t13 = (((55 >> ($l1 & 31)) & 1) === 0);
if ($t13) { break 3; }
} while (false);
$s0 = $l0;
return $s0;
} while (false);
$s0 = (($l0 === 1)) ? 3 : 7;
return $s0;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
