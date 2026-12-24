<?php
namespace AstroPHP\Internal\Generated;
final class C13 {
public static function f13($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l1 = $l1;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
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
$l1 = $l1;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = $l3;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 21; } elseif ($t1 === 2) { break 21; } elseif ($t1 === 3) { break 21; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 21; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 5; } elseif ($t1 === 8) { break 6; } elseif ($t1 === 9) { break 7; } elseif ($t1 === 10) { break 8; } elseif ($t1 === 11) { break 9; } elseif ($t1 === 12) { break 10; } elseif ($t1 === 13) { break 11; } elseif ($t1 === 14) { break 20; } elseif ($t1 === 15) { break 19; } elseif ($t1 === 16) { break 17; } elseif ($t1 === 17) { break 16; } elseif ($t1 === 18) { break 1; } elseif ($t1 === 19) { break 1; } elseif ($t1 === 20) { break 1; } elseif ($t1 === 21) { break 1; } elseif ($t1 === 22) { break 1; } elseif ($t1 === 23) { break 1; } elseif ($t1 === 24) { break 1; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 1; } elseif ($t1 === 27) { break 1; } elseif ($t1 === 28) { break 1; } elseif ($t1 === 29) { break 1; } elseif ($t1 === 30) { break 1; } elseif ($t1 === 31) { break 1; } elseif ($t1 === 32) { break 15; } elseif ($t1 === 33) { break 15; } elseif ($t1 === 34) { break 15; } elseif ($t1 === 35) { break 15; } elseif ($t1 === 36) { break 15; } elseif ($t1 === 37) { break 15; } elseif ($t1 === 38) { break 15; } elseif ($t1 === 39) { break 15; } elseif ($t1 === 40) { break 15; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 1; } elseif ($t1 === 49) { break 1; } elseif ($t1 === 50) { break 1; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 14; } elseif ($t1 === 65) { break 14; } elseif ($t1 === 66) { break 14; } elseif ($t1 === 67) { break 14; } elseif ($t1 === 68) { break 14; } elseif ($t1 === 69) { break 14; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
C1615::f1615($l2, ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF);
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 19; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C13::f13($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t6 = $l4;
if ($t6) { continue 1; }
break 20;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
C13::f13($l0, ($l1 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
break 18;
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
C10::f10($l0, ((unpack('V', $__astroPHP_M, $t8)[1]) + 8) & 0xFFFFFFFF);
break 17;
} while (false);
do {
do {
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l3 = ord($__astroPHP_M[$t10]);
$t11 = ($l3 !== 16);
if ($t11) { break 1; }
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
C30::f30($l0, ((unpack('V', $__astroPHP_M, $t12)[1]) + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
do {
$t13 = ((($l3 + 4294967291) & 0xFFFFFFFF) < 43);
if ($t13) { break 1; }
C31::f31($l0, $l4);
break 2;
} while (false);
$t14 = (($l3 & 62) !== 8);
if ($t14) { break 9; }
C32::f32($l0, $l4);
} while (false);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 13;
} while (false);
do {
do {
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l3 = ord($__astroPHP_M[$t16]);
$t17 = ($l3 !== 16);
if ($t17) { break 1; }
$t18 = $l1 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
C30::f30($l0, ((unpack('V', $__astroPHP_M, $t18)[1]) + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
do {
$t19 = ((($l3 + 4294967291) & 0xFFFFFFFF) < 43);
if ($t19) { break 1; }
C31::f31($l0, $l4);
break 2;
} while (false);
$t20 = (($l3 & 62) !== 8);
if ($t20) { break 7; }
C32::f32($l0, $l4);
} while (false);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 12;
} while (false);
do {
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) === 255);
if ($t23) { break 1; }
C33::f33($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t24 = $l1 + 16; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = ((ord($__astroPHP_M[$t24])) === 255);
if ($t25) { break 1; }
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t26 = $l1 + 24; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((ord($__astroPHP_M[$t26])) === 255);
if ($t27) { break 1; }
C10::f10($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 11;
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = unpack('V', $__astroPHP_M, $t28)[1];
C10::f10($l0, ($l3 + 8) & 0xFFFFFFFF);
C13::f13($l0, ($l3 + 16) & 0xFFFFFFFF);
$l1 = ($l3 + 24) & 0xFFFFFFFF;
$t29 = $l3 + 24; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ((ord($__astroPHP_M[$t29])) !== 255);
if ($t30) { continue 10; }
break 13;
} while (false);
$t31 = $l1 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = ((unpack('V', $__astroPHP_M, $t31)[1]) + 32) & 0xFFFFFFFF;
continue 9;
} while (false);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l1 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l1 + 8; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = ((ord($__astroPHP_M[$t33])) === 255);
if ($t34) { break 11; }
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
break 11;
} while (false);
$t35 = $l1 + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l1 = unpack('V', $__astroPHP_M, $t35)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t36 = $l2 + 20; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l1 === 0);
if ($t37) { break 10; }
$t38 = $l2 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l3 = unpack('V', $__astroPHP_M, $t38)[1];
$l5 = ($l3 + (__mul32($l1, 36))) & 0xFFFFFFFF;
$l1 = ($l3 + 36) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l1;
do {
$l1 = $l3;
$t39 = $l1 + 8; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$t40 = ((ord($__astroPHP_M[$t39])) === 255);
if ($t40) { break 1; }
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
do {
$t41 = $l2 + 12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l1 === 0);
if ($t42) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t43 = $l2 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C13::f13($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t44 = $l4;
if ($t44) { continue 1; }
break;
}
} while (false);
$l4 = (int)(($l6 === $l5));
$l1 = ($l6 + (($l4) ? 0 : 36)) & 0xFFFFFFFF;
$l3 = $l6;
$t45 = $l4;
if ($t45) { break 11; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t46 = ($l3 <= 63);
if ($t46) { break 1; }
C34::f34($l0, $l1);
break 8;
} while (false);
C1902::f1902(1060252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t47 = (((($l3 + 4294967255) & 0xFFFFFFFF) & 255) <= 246);
if ($t47) { break 1; }
C35::f35($l0, $l1);
break 7;
} while (false);
C1902::f1902(1060252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l1 = unpack('V', $__astroPHP_M, $t48)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l1 = unpack('V', $__astroPHP_M, $t49)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t50 = $l1 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l6 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l6 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t51)[1]) + 8) & 0xFFFFFFFF);
do {
$t52 = $l2 + 28; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l1 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l1 === 0);
if ($t53) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t54 = $l2 + 24; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l3 = unpack('V', $__astroPHP_M, $t54)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C13::f13($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t55 = $l4;
if ($t55) { continue 1; }
break;
}
} while (false);
do {
$t56 = $l6 + 12; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l1 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = ($l1 === 0);
if ($t57) { break 1; }
C36::f36($l0, $l1);
} while (false);
$t58 = $l6 + 16; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l1 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l1 === 0);
if ($t59) { break 2; }
C37::f37($l0, $l1);
break 2;
} while (false);
$t60 = $l1 + 4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
C10::f10($l0, ((unpack('V', $__astroPHP_M, $t60)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
