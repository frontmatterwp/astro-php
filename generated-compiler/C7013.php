<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7013 {
public static function f7013($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = ($l2 + (__mul32((unpack('V', $__astroCompiler_M, $t1)[1]), 24))) & 0xFFFFFFFF;
$t2 = $l1 + 1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
$t3 = $l1 + 2; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = (ord($__astroCompiler_M[$t3])) & 1;
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l6 = (ord($__astroCompiler_M[$t4])) & 1;
$t5 = $l1 + 3; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l7 = (ord($__astroCompiler_M[$t5])) & 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t6 = ($l2 === $l3);
if ($t6) { break 2; }
$l8 = ($l2 + 24) & 0xFFFFFFFF;
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l9 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l10 = ($l9 + (__mul32((unpack('V', $__astroCompiler_M, $t8)[1]), 12))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$l0 = $l9;
$t9 = ($l0 !== $l10);
if ($t9) { break 1; }
$l2 = $l8;
continue 3;
} while (false);
$l9 = ($l0 + 12) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t10 = $l0; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) + 4294967295) & 0xFFFFFFFF;
if ($t11 === 0) { break 6; } elseif ($t11 === 1) { break 1; } elseif ($t11 === 2) { continue 9; } elseif ($t11 === 3) { continue 9; } elseif ($t11 === 4) { continue 9; } elseif ($t11 === 5) { break 3; } elseif ($t11 === 6) { break 7; } elseif ($t11 === 7) { break 4; } elseif ($t11 === 8) { break 5; } else { continue 9; }
} while (false);
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l0 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = (($l4 & 1) === 0);
if ($t13) { continue 6; }
break 8;
} while (false);
do {
$t14 = $l0 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l0 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) === 0);
if ($t16) { break 1; }
$t17 = $l6;
if ($t17) { break 8; }
} while (false);
$t18 = C7013::f7013(($l0 + 16) & 0xFFFFFFFF, $l1);
$t19 = ($t18 === 0);
if ($t19) { continue 5; }
break 7;
} while (false);
do {
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l0 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l0 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 1; }
$t23 = $l7;
if ($t23) { break 7; }
} while (false);
$t24 = C7013::f7013(($l0 + 24) & 0xFFFFFFFF, $l1);
$t25 = ($t24 === 0);
if ($t25) { continue 4; }
break 6;
} while (false);
$t26 = $l0 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l0 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l5 === 0);
if ($t27) { break 2; }
$t28 = $l0 + 32; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) < 2);
if ($t29) { break 2; }
break 5;
} while (false);
$t30 = (($l4 & 1) === 0);
if ($t30) { continue 2; }
$t31 = $l0 + 4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = C7014::f7014(unpack('V', $__astroCompiler_M, $t31)[1]);
$t33 = ($t32 === 0);
if ($t33) { continue 2; }
break 4;
} while (false);
$t34 = C7013::f7013(($l0 + 8) & 0xFFFFFFFF, $l1);
$t35 = ($t34 === 0);
if ($t35) { continue 1; }
break;
}
break;
}
} while (false);
return (int)(($l2 !== $l3));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
