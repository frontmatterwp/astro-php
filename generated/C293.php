<?php
namespace AstroPHP\Internal\Generated;
final class C293 {
public static function f293($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$l5 = ($l1 + 48) & 0xFFFFFFFF;
$l3 = $l3;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l3;
do {
do {
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (__s32((__s8_32(ord($__astroPHP_M[$t3])))) > __s32(4294967295));
if ($t4) { break 2; }
$t5 = C297::f297($l5);
break 3;
} while (false);
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l1 + 56; $t7 = ($l3 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
C819::f819($l1, $l2, $l6 & 1);
$t8 = $l1 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = 4294967295;
do {
$t9 = $l1 + 56; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 52; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l8 = (int)(($l6 === (unpack('V', $__astroPHP_M, $t10)[1])));
$t11 = $l8;
if ($t11) { break 1; }
do {
$t12 = $l6; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l3 = __s8_32(ord($__astroPHP_M[$t12]));
$t13 = (__s32($l3) > __s32(4294967295));
if ($t13) { break 1; }
$t14 = C296::f296($l5);
$l3 = $t14;
break 2;
} while (false);
$l3 = $l3;
} while (false);
$l9 = 4294967295;
do {
do {
$l3 = $l3;
$t15 = ($l3 === 4294967295);
if ($t15) { break 1; }
do {
do {
$t16 = ($l3 < 128);
if ($t16) { break 1; }
$t17 = ((($l3 > 918015)) ? 1059993 : ((($l3 >> (9 & 31)) + 1129408) & 0xFFFFFFFF)); if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (((((ord($__astroPHP_M[$t17])) << (5 & 31)) & 0xFFFFFFFF) + (($l3 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l10 = ((int)((($l3 & 2097150) === 8204))) | ((ord($__astroPHP_M[$t18])) >> (($l3 & 7) & 31));
break 2;
} while (false);
$t19 = $l3 + 1128640; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l10 = ((ord($__astroPHP_M[$t19])) & 2) >> (1 & 31);
} while (false);
$l9 = $l3;
$t20 = $l10 & 1;
if ($t20) { break 2; }
} while (false);
$l6 = $l9;
$t21 = $l1 + 56; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = (__s32((($l7 - $l3) & 0xFFFFFFFF)) >= __s32(1));
if ($t22) { break 4; }
do {
$t23 = $l2 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l2 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l3 = ($l3 - $l7) & 0xFFFFFFFF;
$t25 = ((((unpack('V', $__astroPHP_M, $t23)[1]) - (unpack('V', $__astroPHP_M, $t24)[1])) & 0xFFFFFFFF) >= $l3);
if ($t25) { break 1; }
C1785::f1785($l2, $l3);
} while (false);
do {
$t26 = ($l3 === 0);
if ($t26) { break 1; }
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t27)[1], $l7, $l3);
} while (false);
$t28 = $l2 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l9 = ((unpack('V', $__astroPHP_M, $t28)[1]) + $l3) & 0xFFFFFFFF;
$t29 = $l2 + 4; $t30 = $l9; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l3 = 0;
$t31 = ($l6 === 92);
if ($t31) { continue 3; }
$t32 = $l1 + 64; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l3 = unpack('V', $__astroPHP_M, $t33)[1];
$l6 = ($l9 - $l3) & 0xFFFFFFFF;
C299::f299(($l4 + 8) & 0xFFFFFFFF, $l1, unpack('V', $__astroPHP_M, $t32)[1], $l3, $l6);
$t34 = (($l1 + 74) & 0xFFFFFFFF); $t35 = 1; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$t36 = $l0 + 4; $t37 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0; $t39 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
do {
$t40 = $l8;
if ($t40) { break 1; }
do {
$t41 = $l6; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = (__s32((__s8_32(ord($__astroPHP_M[$t41])))) > __s32(4294967295));
if ($t42) { break 1; }
$t43 = C297::f297($l5);
continue 3;
} while (false);
$t44 = $l1 + 56; $t45 = ($l6 + 1) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
continue 2;
} while (false);
break;
}
break;
}
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1081444, 40, 1081484);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
