<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2887 {
public static function f2887($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
C3449::f3449(($l4 + 8) & 0xFFFFFFFF, ($l3 + 340) & 0xFFFFFFFF);
$t0 = $l4 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 4294967280) & 0xFFFFFFFF;
$t1 = $l4 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 112; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l7 = ord($__astroCompiler_M[$t2]);
$l8 = (int)((($l7 & 255) === 2));
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t3 = ((($l5 + 16) & 0xFFFFFFFF) === $l6);
if ($t3) { break 1; }
$t4 = (($l5 + 12) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l9 = unpack('V', $__astroCompiler_M, $t4)[1];
$l10 = 0;
$t5 = (($l5 + 8) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 2 > $__astroCompiler_N) __oob($t5);
$l11 = (ord($__astroCompiler_M[$t5]) | (ord($__astroCompiler_M[$t5 + 1]) << 8));
$l12 = ($l11 + 4294967152) & 0xFFFFFFFF;
$t6 = ($l12 > 5);
if ($t6) { break 2; }
$t7 = ((((1 << ($l12 & 31)) & 0xFFFFFFFF) & 35) === 0);
if ($t7) { break 2; }
break 7;
} while (false);
C11753::f11753(1094512, 40, 1099552);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
$t8 = ($l11 + 4294967185) & 0xFFFFFFFF;
if ($t8 === 0) { break 11; } elseif ($t8 === 1) { break 5; } elseif ($t8 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t9 = ($l11 + 4294967170) & 0xFFFFFFFF;
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 5; } elseif ($t9 === 2) { break 4; } else { break 1; }
} while (false);
$t10 = ($l11 !== 3);
if ($t10) { break 4; }
break 10;
} while (false);
$t11 = (($l7 & 255) !== 2);
if ($t11) { break 9; }
$t12 = $l9 + 66; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 1);
if ($t13) { break 9; }
$t14 = ((($l5 + 8) & 0xFFFFFFFF) === $l6);
if ($t14) { break 4; }
do {
$t15 = $l5; if ($t15 < 0 || $t15 + 2 > $__astroCompiler_N) __oob($t15);
$l11 = (ord($__astroCompiler_M[$t15]) | (ord($__astroCompiler_M[$t15 + 1]) << 8));
$t16 = ($l11 === 140);
if ($t16) { break 1; }
$t17 = ($l11 !== 7);
if ($t17) { break 10; }
$t18 = (($l5 + 4) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = (unpack('V', $__astroCompiler_M, $t18)[1]) + 29; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) !== 1);
if ($t20) { break 10; }
} while (false);
$t21 = $l9 + 60; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l5;
if ($t22) { break 8; }
C11809::f11809(1099504);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t23 = ($l8 === 0);
if ($t23) { break 6; }
$t24 = $l9 + 33; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ord($__astroCompiler_M[$t24]);
if ($t25) { break 6; }
break 2;
} while (false);
$t26 = ($l8 === 0);
if ($t26) { break 4; }
$t27 = $l9 + 33; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ord($__astroCompiler_M[$t27]);
if ($t28) { break 4; }
} while (false);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11809::f11809(1099488);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l9 + 28; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l5 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l5;
if ($t30) { break 2; }
C11809::f11809(1099536);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = $l9 + 28; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l5 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l5;
if ($t32) { break 1; }
C11809::f11809(1099520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t33 = $l0; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l11 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l11; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ord($__astroCompiler_M[$t34]);
if ($t35) { break 1; }
$t36 = $l11; $t37 = 1; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255);
$l10 = ($l3 + 224) & 0xFFFFFFFF;
C5643::f5643($l4, $l10, $l5);
$t38 = $l4 + 28; $t39 = 0; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l4; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
$t41 = $l4 + 20; $t42 = unpack('P', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
$t43 = C2882::f2882(($l4 + 20) & 0xFFFFFFFF);
$t44 = ($t43 === 0);
if ($t44) { break 3; }
$l0 = ($l0 + 12) & 0xFFFFFFFF;
break 2;
} while (false);
$l0 = ($l0 + 12) & 0xFFFFFFFF;
break 3;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t45 = C2882::f2882(($l4 + 20) & 0xFFFFFFFF);
$l5 = $t45;
$t46 = ($l5 === 0);
if ($t46) { break 2; }
$t47 = C2721::f2721($l10, $l5);
$l11 = $t47;
$l6 = $l11 & 8;
$t48 = (($l11 & 22) === 0);
if ($t48) { continue 1; }
$t49 = $l6;
if ($t49) { continue 1; }
break;
}
C1018::f1018(($l4 + 20) & 0xFFFFFFFF, $l3, 1096124, 4, $l5, 1);
C2888::f2888($l0, ($l4 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
C11809::f11809(1096304);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t50 = $l3 + 352; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l5 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l0; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
C1072::f1072(($l4 + 20) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t51)[1]) + 4294967280) & 0xFFFFFFFF, $l1, $l2, $l3);
$t52 = C1020::f1020($l5, ($l4 + 20) & 0xFFFFFFFF);
$l10 = $t52;
} while (false);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l10;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
