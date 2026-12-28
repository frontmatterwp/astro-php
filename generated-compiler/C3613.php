<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3613 {
public static function f3613($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = C3601::f3601($l0, 39);
$l1 = $t0;
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('P', $__astroCompiler_M, $t1)[1];
do {
do {
do {
$t2 = $l1;
if ($t2) { break 1; }
$l2 = ($l5 & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = 1;
$t3 = (($l5 & 256) !== 0);
if ($t3) { break 2; }
$l2 = ($l5 & 0xFFFFFFFF);
$t4 = (($l2 & 255) + 4294967189) & 0xFFFFFFFF;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 1; } else { break 2; }
} while (false);
C3604::f3604($l0);
$t5 = $l0 + 296; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l1 = ord($__astroCompiler_M[$t5]);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t6 = (($l2 & 255) + 4294967189) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 1; } elseif ($t6 === 2) { break 1; } elseif ($t6 === 3) { break 3; } else { break 1; }
} while (false);
C11753::f11753(1113514, 40, 1115448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 1;
$t7 = C3619::f3619($l1);
$l2 = $t7;
do {
$t8 = (($l1 & 255) === 10);
if ($t8) { break 1; }
$t9 = ($l2 === 0);
if ($t9) { break 17; }
} while (false);
$t10 = $l0 + 542; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ord($__astroCompiler_M[$t10]);
if ($t11) { break 2; }
$s0 = 2;
return $s0;
} while (false);
$l3 = 2;
$l2 = $l1 & 255;
$t12 = ((($l2 + 4294967188) & 0xFFFFFFFF) < 2);
if ($t12) { break 15; }
$t13 = ($l2 === 102);
if ($t13) { break 2; }
$t14 = ($l2 === 133);
if ($t14) { break 3; }
C3604::f3604($l0);
$t15 = $l0 + 296; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l3 = ord($__astroCompiler_M[$t15]);
$t16 = C4207::f4207($l1);
$l2 = $t16;
$l4 = $l1 & 255;
$t17 = ($l4 === 39);
if ($t17) { break 8; }
$t18 = $l2;
if ($t18) { break 6; }
break 8;
} while (false);
C3618::f3618($l0, 10);
C3604::f3604($l0);
do {
$t19 = $l0 + 296; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l1 = ord($__astroCompiler_M[$t19]);
$t20 = ($l1 + 4294967196) & 0xFFFFFFFF;
if ($t20 === 0) { break 7; } elseif ($t20 === 1) { break 15; } elseif ($t20 === 2) { break 15; } elseif ($t20 === 3) { break 7; } else { break 1; }
} while (false);
$t21 = ($l1 !== 19);
if ($t21) { break 14; }
C3604::f3604($l0);
$t22 = $l0 + 296; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l0 = ord($__astroCompiler_M[$t22]);
$t23 = ($l0 === 103);
if ($t23) { break 14; }
$t24 = ($l0 === 130);
if ($t24) { break 14; }
$t25 = ($l0 === 141);
if ($t25) { break 14; }
$t26 = C3619::f3619($l0);
$s0 = ($t26) ? 2 : 0;
return $s0;
} while (false);
C3604::f3604($l0);
$t27 = $l0 + 296; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l0 = ord($__astroCompiler_M[$t27]);
$t28 = ($l0 !== 4);
if ($t28) { break 2; }
break 5;
} while (false);
C3604::f3604($l0);
$t29 = $l0 + 296; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l1 = ord($__astroCompiler_M[$t29]);
$t30 = ($l1 === 99);
if ($t30) { break 2; }
$t31 = ($l1 === 109);
if ($t31) { break 4; }
$t32 = ($l1 === 148);
if ($t32) { break 4; }
break 6;
} while (false);
$t33 = C4126::f4126($l0);
$s0 = ($t33) ? 1 : 2;
return $s0;
} while (false);
$t34 = $l0 + 552; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$s0 = ((ord($__astroCompiler_M[$t34])) + 1) & 0xFFFFFFFF;
return $s0;
} while (false);
$t35 = C3619::f3619($l3);
$t36 = ($t35 === 0);
if ($t36) { break 2; }
$s0 = (int)((($l3 & 255) === 50));
return $s0;
} while (false);
$s0 = 0;
return $s0;
} while (false);
$t37 = C3619::f3619($l1);
$l1 = $t37;
do {
$t38 = ($l4 === 31);
if ($t38) { break 1; }
$t39 = ($l1 === 0);
if ($t39) { break 2; }
} while (false);
$l1 = 1;
$l3 = $l3 & 255;
$t40 = ($l3 + 4294967197) & 0xFFFFFFFF;
if ($t40 === 0) { break 5; } elseif ($t40 === 1) { break 3; } elseif ($t40 === 2) { break 6; } elseif ($t40 === 3) { break 6; } elseif ($t40 === 4) { break 3; } else { break 2; }
} while (false);
$s0 = 1;
return $s0;
} while (false);
$t41 = ($l3 === 126);
if ($t41) { break 2; }
$t42 = ($l3 !== 133);
if ($t42) { break 4; }
} while (false);
$l1 = 2;
break 3;
} while (false);
C3604::f3604($l0);
$l3 = 0;
$t43 = $l0 + 296; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$l0 = ord($__astroCompiler_M[$t43]);
$t44 = ((($l0 + 4294967197) & 0xFFFFFFFF) < 2);
if ($t44) { break 3; }
$t45 = ($l0 === 103);
if ($t45) { break 3; }
$t46 = ($l0 === 133);
if ($t46) { break 3; }
break 2;
} while (false);
$l1 = 0;
} while (false);
$l3 = $l1;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
