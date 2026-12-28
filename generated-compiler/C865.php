<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C865 {
public static function f865($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967286) & 0xFFFFFFFF;
if ($t1 === 0) { break 8; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 10; } elseif ($t1 === 3) { break 10; } elseif ($t1 === 4) { break 10; } elseif ($t1 === 5) { break 2; } elseif ($t1 === 6) { break 9; } elseif ($t1 === 7) { break 10; } elseif ($t1 === 8) { break 3; } elseif ($t1 === 9) { break 4; } elseif ($t1 === 10) { break 10; } elseif ($t1 === 11) { break 5; } elseif ($t1 === 12) { break 10; } elseif ($t1 === 13) { break 10; } elseif ($t1 === 14) { break 6; } else { break 10; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1]);
C863::f863($l0, $l1);
break 13;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
C921::f921($l0, unpack('V', $__astroCompiler_M, $t5)[1]);
break 12;
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
C864::f864($l0, unpack('V', $__astroCompiler_M, $t6)[1]);
break 11;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C773::f773($l0, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1]);
do {
$t10 = $l0 + 448; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ord($__astroCompiler_M[$t10]);
if ($t11) { break 1; }
$t12 = $l1 + 66; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) === 0);
if ($t13) { break 10; }
break 9;
} while (false);
$t14 = $l1 + 66; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = $l0 + 258; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t14])) & (ord($__astroCompiler_M[$t15]))) & 1;
if ($t16) { break 8; }
break 9;
} while (false);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C918::f918($l0, unpack('V', $__astroCompiler_M, $t17)[1]);
break 9;
} while (false);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l1 = ((unpack('V', $__astroCompiler_M, $t18)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
C916::f916($l0, unpack('V', $__astroCompiler_M, $t19)[1]);
break 6;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l3 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l3 + 8; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) === 0);
if ($t22) { break 2; }
} while (false);
C772::f772($l0, $l1);
break 4;
} while (false);
$t23 = $l3 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C921::f921($l0, unpack('V', $__astroCompiler_M, $t23)[1]);
break 3;
} while (false);
C11382::f11382(($l0 + 144) & 0xFFFFFFFF, 1083690, 6);
} while (false);
$l4 = ($l0 + 144) & 0xFFFFFFFF;
C11382::f11382($l4, 1083696, 8);
do {
$t24 = $l1 + 65; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) === 0);
if ($t25) { break 1; }
C11382::f11382($l4, 1083704, 1);
} while (false);
do {
$t26 = $l1 + 16; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = ((unpack('V', $__astroCompiler_M, $t26)[1]) === 0);
if ($t27) { break 1; }
C11382::f11382($l4, 1082335, 1);
$t28 = $l1 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 20; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
C11382::f11382($l4, unpack('V', $__astroCompiler_M, $t28)[1], unpack('V', $__astroCompiler_M, $t29)[1]);
} while (false);
C11382::f11382($l4, 1083705, 1);
$t30 = $l1 + 44; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C775::f775($l0, unpack('V', $__astroCompiler_M, $t30)[1]);
C11382::f11382($l4, 1083706, 2);
$t31 = $l1 + 52; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = ((unpack('V', $__astroCompiler_M, $t31)[1]) === 0);
if ($t32) { break 1; }
C11382::f11382($l4, 1083986, 2);
$t33 = $l1 + 52; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t33)[1]) + 24) & 0xFFFFFFFF);
$t34 = $l2 + 12; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l1 = ((unpack('V', $__astroCompiler_M, $t34)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t35 = $l2 + 8; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l3 = unpack('V', $__astroCompiler_M, $t35)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t36 = ($l1 === 0);
if ($t36) { break 2; }
C919::f919($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11382::f11382($l4, 1083689, 1);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
