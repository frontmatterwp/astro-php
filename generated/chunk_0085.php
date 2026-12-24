<?php
namespace AstroValidation;
function f2959($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l3 = ($l2 + 4294967289) & 0xFFFFFFFF;
$l4 = (($l3 > $l2)) ? 0 : $l3;
$l5 = (((($l1 + 3) & 0xFFFFFFFF) & 4294967292) - $l1) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
do {
do {
do {
do {
$t1 = (($l1 + $l3) & 0xFFFFFFFF); if ($t1 + 1 > $__hbN) __oob($t1);
$l6 = ord($__hbM[$t1]);
$l7 = __s8_32($l6 & 255);
$t2 = (__s32($l7) < __s32(0));
if ($t2) { break 1; }
$t3 = (($l5 - $l3) & 0xFFFFFFFF) & 3;
if ($t3) { break 2; }
$t4 = ($l3 >= $l4);
if ($t4) { break 3; }
while (true) {
$l6 = ($l1 + $l3) & 0xFFFFFFFF;
$t5 = (($l6 + 4) & 0xFFFFFFFF); if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l6; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t5)[1]) | (unpack('V', $__hbM, $t6)[1])) & 2155905152;
if ($t7) { break 4; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t8 = ($l3 < $l4);
if ($t8) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 1103806595072;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = $l6 + 1146970; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ((ord($__hbM[$t9])) + 4294967294) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 3; } else { break 8; }
} while (false);
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t11 = ($l6 < $l2);
if ($t11) { break 3; }
$l9 = 0;
break 7;
} while (false);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$t12 = ($l8 < $l2);
if ($t12) { break 3; }
$l9 = 0;
break 6;
} while (false);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$t13 = ($l8 < $l2);
if ($t13) { break 3; }
$l9 = 0;
break 5;
} while (false);
$t14 = (($l1 + $l6) & 0xFFFFFFFF); if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = (__s32((__s8_32(ord($__hbM[$t14])))) > __s32(4294967231));
if ($t15) { break 4; }
break 5;
} while (false);
$t16 = (($l1 + $l8) & 0xFFFFFFFF); if ($t16 + 1 > $__hbN) __oob($t16);
$l8 = __s8_32(ord($__hbM[$t16]));
do {
do {
do {
$t17 = ($l6 + 4294967072) & 0xFFFFFFFF;
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 3; } elseif ($t17 === 2) { break 3; } elseif ($t17 === 3) { break 3; } elseif ($t17 === 4) { break 3; } elseif ($t17 === 5) { break 3; } elseif ($t17 === 6) { break 3; } elseif ($t17 === 7) { break 3; } elseif ($t17 === 8) { break 3; } elseif ($t17 === 9) { break 3; } elseif ($t17 === 10) { break 3; } elseif ($t17 === 11) { break 3; } elseif ($t17 === 12) { break 3; } elseif ($t17 === 13) { break 2; } else { break 3; }
} while (false);
$t18 = (($l8 & 4294967264) === 4294967200);
if ($t18) { break 4; }
break 5;
} while (false);
$t19 = (__s32($l8) > __s32(4294967199));
if ($t19) { break 4; }
break 3;
} while (false);
do {
$t20 = (((($l7 + 31) & 0xFFFFFFFF) & 255) < 12);
if ($t20) { break 1; }
$t21 = (($l7 & 4294967294) !== 4294967278);
if ($t21) { break 4; }
$t22 = (__s32($l8) < __s32(4294967232));
if ($t22) { break 3; }
break 4;
} while (false);
$t23 = (__s32($l8) < __s32(4294967232));
if ($t23) { break 2; }
break 3;
} while (false);
$t24 = (($l1 + $l8) & 0xFFFFFFFF); if ($t24 + 1 > $__hbN) __oob($t24);
$l8 = __s8_32(ord($__hbM[$t24]));
do {
do {
do {
do {
$t25 = ($l6 + 4294967056) & 0xFFFFFFFF;
if ($t25 === 0) { break 2; } elseif ($t25 === 1) { break 1; } elseif ($t25 === 2) { break 1; } elseif ($t25 === 3) { break 1; } elseif ($t25 === 4) { break 3; } else { break 1; }
} while (false);
$t26 = (((($l7 + 15) & 0xFFFFFFFF) & 255) > 2);
if ($t26) { break 5; }
$t27 = (__s32($l8) < __s32(4294967232));
if ($t27) { break 3; }
break 5;
} while (false);
$t28 = (((($l8 + 112) & 0xFFFFFFFF) & 255) < 48);
if ($t28) { break 2; }
break 4;
} while (false);
$t29 = (__s32($l8) > __s32(4294967183));
if ($t29) { break 3; }
} while (false);
do {
$l6 = ($l3 + 2) & 0xFFFFFFFF;
$t30 = ($l6 < $l2);
if ($t30) { break 1; }
$l9 = 0;
break 3;
} while (false);
do {
$t31 = (($l1 + $l6) & 0xFFFFFFFF); if ($t31 + 1 > $__hbN) __oob($t31);
$t32 = (__s32((__s8_32(ord($__hbM[$t31])))) <= __s32(4294967231));
if ($t32) { break 1; }
$l9 = 2203318222848;
break 3;
} while (false);
$l9 = 0;
$l6 = ($l3 + 3) & 0xFFFFFFFF;
$t33 = ($l6 >= $l2);
if ($t33) { break 2; }
$t34 = (($l1 + $l6) & 0xFFFFFFFF); if ($t34 + 1 > $__hbN) __oob($t34);
$t35 = (__s32((__s8_32(ord($__hbM[$t34])))) < __s32(4294967232));
if ($t35) { break 3; }
$l9 = 3302829850624;
break 2;
} while (false);
$l9 = 0;
$l6 = ($l3 + 2) & 0xFFFFFFFF;
$t36 = ($l6 >= $l2);
if ($t36) { break 1; }
$t37 = (($l1 + $l6) & 0xFFFFFFFF); if ($t37 + 1 > $__hbN) __oob($t37);
$t38 = (__s32((__s8_32(ord($__hbM[$t37])))) <= __s32(4294967231));
if ($t38) { break 2; }
$l9 = 2203318222848;
} while (false);
$t39 = $l0 + 4; $t40 = $l9 | $l3; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l0; $t42 = 1; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
return;
} while (false);
$l3 = ($l6 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$t43 = ($l3 >= $l2);
if ($t43) { break 1; }
while (true) {
$t44 = (($l1 + $l3) & 0xFFFFFFFF); if ($t44 + 1 > $__hbN) __oob($t44);
$t45 = (__s32((__s8_32(ord($__hbM[$t44])))) < __s32(0));
if ($t45) { break 2; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t46 = ($l2 !== $l3);
if ($t46) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t47 = ($l3 < $l2);
if ($t47) { continue 1; }
break;
}
} while (false);
$t48 = $l0 + 8; $t49 = $l2; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0 + 4; $t51 = $l1; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = 0; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
}

function f2960($l0) {
$l1 = 0;
$l1 = 1;
do {
do {
$t0 = ($l0 < 888);
if ($t0) { break 1; }
$t1 = ($l0 < 262142);
if ($t1) { break 2; }
$t2 = ($l0 === 917505);
if ($t2) { break 1; }
$t3 = ((($l0 + 4294049760) & 0xFFFFFFFF) < 96);
if ($t3) { break 1; }
$t4 = ((($l0 + 4294049536) & 0xFFFFFFFF) < 240);
if ($t4) { break 1; }
$t5 = ((($l0 + 4293984256) & 0xFFFFFFFF) < 65534);
if ($t5) { break 1; }
$l1 = (int)(((($l0 + 4293918720) & 0xFFFFFFFF) < 65534));
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$t6 = f2961($l0);
return $t6 ^ 1;
}

function f2961($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$l2 = (($l0 < 111356)) ? 0 : 30;
$t0 = $l2;
$l2 = ($l2 + 15) & 0xFFFFFFFF;
$t1 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148536; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = (($l0 < ((unpack('V', $__hbM, $t1)[1]) & 2097151))) ? $t0 : $l2;
$t2 = $l2;
$l2 = ($l2 + 7) & 0xFFFFFFFF;
$t3 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148536; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = (($l0 < ((unpack('V', $__hbM, $t3)[1]) & 2097151))) ? $t2 : $l2;
$t4 = $l2;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t5 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148536; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = (($l0 < ((unpack('V', $__hbM, $t5)[1]) & 2097151))) ? $t4 : $l2;
$t6 = $l2;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$t7 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148536; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = (($l0 < ((unpack('V', $__hbM, $t7)[1]) & 2097151))) ? $t6 : $l2;
$t8 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t9 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148536; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = (($l0 < ((unpack('V', $__hbM, $t9)[1]) & 2097151))) ? $t8 : $l2;
$t10 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148536; if ($t10 + 4 > $__hbN) __oob($t10);
$l3 = ((unpack('V', $__hbM, $t10)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l4 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l3 = (((((int)(($l3 === $l4))) + ((int)(($l3 < $l4)))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l2 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l2 + 1148536) & 0xFFFFFFFF;
$t11 = $l2 + 1148536; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = (unpack('V', $__hbM, $t11)[1]) >> (21 & 31);
$l4 = 1461;
do {
do {
$t12 = ($l3 > 58);
if ($t12) { break 1; }
$t13 = $l5 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l4 = (unpack('V', $__hbM, $t13)[1]) >> (21 & 31);
$t14 = ($l3 === 0);
if ($t14) { break 2; }
} while (false);
$t15 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t15 + 4 > $__hbN) __oob($t15);
$l1 = (unpack('V', $__hbM, $t15)[1]) & 2097151;
} while (false);
do {
$t16 = ((($l4 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t16) { break 1; }
$l3 = ($l0 - $l1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
$t17 = (($l2 + 1142025) & 0xFFFFFFFF); if ($t17 + 1 > $__hbN) __oob($t17);
$l0 = ($l0 + (ord($__hbM[$t17]))) & 0xFFFFFFFF;
$t18 = ($l0 > $l3);
if ($t18) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t19 = ($l4 !== $l2);
if ($t19) { continue 1; }
break;
}
} while (false);
return $l2 & 1;
}

function f2962($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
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
$t0 = $l1;
if ($t0 === 0) { break 7; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 2; } elseif ($t0 === 3) { break 2; } elseif ($t0 === 4) { break 2; } elseif ($t0 === 5) { break 2; } elseif ($t0 === 6) { break 2; } elseif ($t0 === 7) { break 2; } elseif ($t0 === 8) { break 2; } elseif ($t0 === 9) { break 5; } elseif ($t0 === 10) { break 4; } elseif ($t0 === 11) { break 2; } elseif ($t0 === 12) { break 2; } elseif ($t0 === 13) { break 6; } elseif ($t0 === 14) { break 2; } elseif ($t0 === 15) { break 2; } elseif ($t0 === 16) { break 2; } elseif ($t0 === 17) { break 2; } elseif ($t0 === 18) { break 2; } elseif ($t0 === 19) { break 2; } elseif ($t0 === 20) { break 2; } elseif ($t0 === 21) { break 2; } elseif ($t0 === 22) { break 2; } elseif ($t0 === 23) { break 2; } elseif ($t0 === 24) { break 2; } elseif ($t0 === 25) { break 2; } elseif ($t0 === 26) { break 2; } elseif ($t0 === 27) { break 2; } elseif ($t0 === 28) { break 2; } elseif ($t0 === 29) { break 2; } elseif ($t0 === 30) { break 2; } elseif ($t0 === 31) { break 2; } elseif ($t0 === 32) { break 2; } elseif ($t0 === 33) { break 2; } elseif ($t0 === 34) { break 9; } elseif ($t0 === 35) { break 2; } elseif ($t0 === 36) { break 2; } elseif ($t0 === 37) { break 2; } elseif ($t0 === 38) { break 2; } elseif ($t0 === 39) { break 8; } else { break 1; }
} while (false);
$t1 = ($l1 === 92);
if ($t1) { break 2; }
} while (false);
$t2 = ((($l1 + 4294967264) & 0xFFFFFFFF) < 95);
if ($t2) { break 12; }
$t3 = (($l1 & 2097150) === 65438);
if ($t3) { break 12; }
$t4 = ($l1 < 32);
if ($t4) { break 11; }
$t5 = ((($l1 + 4294967169) & 0xFFFFFFFF) < 33);
if ($t5) { break 11; }
$t6 = ((($l1 + 4294909952) & 0xFFFFFFFF) < 6400);
if ($t6) { break 11; }
$t7 = ((($l1 + 4293984256) & 0xFFFFFFFF) < 65534);
if ($t7) { break 11; }
$t8 = ($l1 === 32);
if ($t8) { break 11; }
$t9 = ((($l1 + 4293918720) & 0xFFFFFFFF) < 65534);
if ($t9) { break 11; }
$t10 = ($l1 < 133);
if ($t10) { break 10; }
$t11 = f2963($l1);
$t12 = $t11;
if ($t12) { break 11; }
$t13 = ($l1 < 768);
if ($t13) { break 8; }
$t14 = f2964($l1);
$t15 = ($t14 === 0);
if ($t15) { break 9; }
break 11;
} while (false);
$t16 = $l0 + 2; $t17 = 0; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l0; $t19 = 23644; if ($t18 + 2 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255);
break 13;
} while (false);
$t20 = $l0 + 2; $t21 = 0; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l0; $t23 = 28252; if ($t22 + 2 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255);
break 12;
} while (false);
$t24 = $l0 + 2; $t25 = 0; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l0; $t27 = 29788; if ($t26 + 2 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255);
break 11;
} while (false);
$t28 = $l0 + 2; $t29 = 0; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l0; $t31 = 29276; if ($t30 + 2 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255);
break 10;
} while (false);
$t32 = $l0 + 2; $t33 = 0; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$t34 = $l0; $t35 = 12380; if ($t34 + 2 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255);
break 9;
} while (false);
$t36 = ($l2 === 0);
if ($t36) { break 6; }
$t37 = $l0 + 2; $t38 = 0; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
$t39 = $l0; $t40 = 10076; if ($t39 + 2 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255);
break 8;
} while (false);
$t41 = $l3;
if ($t41) { break 6; }
break 5;
} while (false);
$t42 = ($l1 < 173);
if ($t42) { break 2; }
} while (false);
$t43 = f2965($l1);
$t44 = $t43;
if ($t44) { break 2; }
$t45 = f2966($l1);
$t46 = $t45;
if ($t46) { break 2; }
} while (false);
$t47 = f2960($l1);
$t48 = $t47;
if ($t48) { break 2; }
} while (false);
$t49 = $l4 + 8; $t50 = 0; if ($t49 + 1 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255);
$t51 = $l4 + 6; $t52 = 0; if ($t51 + 2 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255);
$t53 = ($l1 >> (20 & 31)) + 1145672; if ($t53 + 1 > $__hbN) __oob($t53);
$t54 = $l4 + 9; $t55 = ord($__hbM[$t53]); if ($t54 + 1 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255);
$t56 = (($l1 >> (4 & 31)) & 15) + 1145672; if ($t56 + 1 > $__hbN) __oob($t56);
$t57 = $l4 + 13; $t58 = ord($__hbM[$t56]); if ($t57 + 1 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255);
$t59 = (($l1 >> (8 & 31)) & 15) + 1145672; if ($t59 + 1 > $__hbN) __oob($t59);
$t60 = $l4 + 12; $t61 = ord($__hbM[$t59]); if ($t60 + 1 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255);
$t62 = (($l1 >> (12 & 31)) & 15) + 1145672; if ($t62 + 1 > $__hbN) __oob($t62);
$t63 = $l4 + 11; $t64 = ord($__hbM[$t62]); if ($t63 + 1 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255);
$t65 = (($l1 >> (16 & 31)) & 15) + 1145672; if ($t65 + 1 > $__hbN) __oob($t65);
$t66 = $l4 + 10; $t67 = ord($__hbM[$t65]); if ($t66 + 1 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255);
$l3 = (__clz32(($l1 | 1))) >> (2 & 31);
$l2 = ((($l4 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$t68 = $l2; $t69 = 123; if ($t68 + 1 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255);
$t70 = (($l2 + 4294967295) & 0xFFFFFFFF); $t71 = 117; if ($t70 + 1 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255);
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t72 = (((($l4 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t73 = 92; if ($t72 + 1 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255);
$t74 = $l4 + 6; if ($t74 + 8 > $__hbN) __oob($t74);
$t75 = $l0; $t76 = unpack('P', $__hbM, $t74)[1]; if ($t75 + 8 > $__hbN) __oob($t75);
__st64($__hbM, $t75, $t76);
$t77 = $l4 + 15; $t78 = 125; if ($t77 + 1 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255);
$t79 = ($l1 & 15) + 1145672; if ($t79 + 1 > $__hbN) __oob($t79);
$t80 = $l4 + 14; $t81 = ord($__hbM[$t79]); if ($t80 + 1 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255);
$t82 = $l4 + 14; if ($t82 + 2 > $__hbN) __oob($t82);
$t83 = $l0 + 8; $t84 = (ord($__hbM[$t82]) | (ord($__hbM[$t82 + 1]) << 8)); if ($t83 + 2 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255); $__hbM[$t83 + 1] = chr(($t84 >> 8) & 255);
$l1 = 10;
break 4;
} while (false);
$t85 = $l0; $t86 = $l1; if ($t85 + 4 > $__hbN) __oob($t85);
$__hbM[$t85] = chr($t86 & 255); $__hbM[$t85 + 1] = chr(($t86 >> 8) & 255); $__hbM[$t85 + 2] = chr(($t86 >> 16) & 255); $__hbM[$t85 + 3] = chr(($t86 >> 24) & 255);
$l1 = 129;
$l3 = 128;
break 3;
} while (false);
$t87 = $l0 + 2; $t88 = 0; if ($t87 + 8 > $__hbN) __oob($t87);
__st64($__hbM, $t87, $t88);
$t89 = $l0; $t90 = 8796; if ($t89 + 2 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255);
} while (false);
$l1 = 2;
$l3 = 0;
} while (false);
$t91 = $l0 + 13; $t92 = $l1; if ($t91 + 1 > $__hbN) __oob($t91);
$__hbM[$t91] = chr($t92 & 255);
$t93 = $l0 + 12; $t94 = $l3; if ($t93 + 1 > $__hbN) __oob($t93);
$__hbM[$t93] = chr($t94 & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f2963($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
do {
do {
do {
do {
$l2 = $l0 >> (8 & 31);
$t0 = ($l2 + 4294967274) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 5; } elseif ($t0 === 2) { break 5; } elseif ($t0 === 3) { break 5; } elseif ($t0 === 4) { break 5; } elseif ($t0 === 5) { break 5; } elseif ($t0 === 6) { break 5; } elseif ($t0 === 7) { break 5; } elseif ($t0 === 8) { break 5; } elseif ($t0 === 9) { break 5; } elseif ($t0 === 10) { break 4; } elseif ($t0 === 11) { break 5; } elseif ($t0 === 12) { break 5; } elseif ($t0 === 13) { break 5; } elseif ($t0 === 14) { break 5; } elseif ($t0 === 15) { break 5; } elseif ($t0 === 16) { break 5; } elseif ($t0 === 17) { break 5; } elseif ($t0 === 18) { break 5; } elseif ($t0 === 19) { break 5; } elseif ($t0 === 20) { break 5; } elseif ($t0 === 21) { break 5; } elseif ($t0 === 22) { break 5; } elseif ($t0 === 23) { break 5; } elseif ($t0 === 24) { break 5; } elseif ($t0 === 25) { break 5; } elseif ($t0 === 26) { break 2; } else { break 3; }
} while (false);
$l1 = (int)(($l0 === 5760));
break 4;
} while (false);
$l1 = (int)(($l0 === 12288));
break 3;
} while (false);
$t1 = $l2;
if ($t1) { break 2; }
$t2 = ($l0 & 255) + 1141769; if ($t2 + 1 > $__hbN) __oob($t2);
$l1 = ord($__hbM[$t2]);
break 2;
} while (false);
$t3 = ($l0 & 255) + 1141769; if ($t3 + 1 > $__hbN) __oob($t3);
$l1 = ((ord($__hbM[$t3])) & 2) >> (1 & 31);
} while (false);
return $l1 & 1;
}

function f2964($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$l2 = (($l0 < 69291)) ? 0 : 16;
$t0 = $l2;
$l2 = $l2 | 8;
$t1 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148920; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = (($l0 < ((unpack('V', $__hbM, $t1)[1]) & 2097151))) ? $t0 : $l2;
$t2 = $l2;
$l2 = $l2 | 4;
$t3 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148920; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = (($l0 < ((unpack('V', $__hbM, $t3)[1]) & 2097151))) ? $t2 : $l2;
$t4 = $l2;
$l2 = $l2 | 2;
$t5 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148920; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = (($l0 < ((unpack('V', $__hbM, $t5)[1]) & 2097151))) ? $t4 : $l2;
$t6 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148920; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = (($l0 < ((unpack('V', $__hbM, $t7)[1]) & 2097151))) ? $t6 : $l2;
$t8 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t9 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148920; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = (($l0 < ((unpack('V', $__hbM, $t9)[1]) & 2097151))) ? $t8 : $l2;
$t10 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1148920; if ($t10 + 4 > $__hbN) __oob($t10);
$l3 = ((unpack('V', $__hbM, $t10)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l4 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l3 = (((((int)(($l3 === $l4))) + ((int)(($l3 < $l4)))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l2 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l2 + 1148920) & 0xFFFFFFFF;
$t11 = $l2 + 1148920; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = (unpack('V', $__hbM, $t11)[1]) >> (21 & 31);
$l4 = 779;
do {
do {
$t12 = ($l3 > 31);
if ($t12) { break 1; }
$t13 = $l5 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l4 = (unpack('V', $__hbM, $t13)[1]) >> (21 & 31);
$t14 = ($l3 === 0);
if ($t14) { break 2; }
} while (false);
$t15 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t15 + 4 > $__hbN) __oob($t15);
$l1 = (unpack('V', $__hbM, $t15)[1]) & 2097151;
} while (false);
do {
$t16 = ((($l4 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t16) { break 1; }
$l3 = ($l0 - $l1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
$t17 = (($l2 + 1144413) & 0xFFFFFFFF); if ($t17 + 1 > $__hbN) __oob($t17);
$l0 = ($l0 + (ord($__hbM[$t17]))) & 0xFFFFFFFF;
$t18 = ($l0 > $l3);
if ($t18) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t19 = ($l4 !== $l2);
if ($t19) { continue 1; }
break;
}
} while (false);
return $l2 & 1;
}

function f2965($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$l2 = (($l0 < 65024)) ? 0 : 6;
$t0 = $l2;
$l2 = ($l2 + 3) & 0xFFFFFFFF;
$t1 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1149052; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = (($l0 < ((unpack('V', $__hbM, $t1)[1]) & 2097151))) ? $t0 : $l2;
$t2 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t3 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1149052; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = (($l0 < ((unpack('V', $__hbM, $t3)[1]) & 2097151))) ? $t2 : $l2;
$t4 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t5 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1149052; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = (($l0 < ((unpack('V', $__hbM, $t5)[1]) & 2097151))) ? $t4 : $l2;
$t6 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1149052; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = ((unpack('V', $__hbM, $t6)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l4 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l3 = (((((int)(($l3 === $l4))) + ((int)(($l3 < $l4)))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l2 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l2 + 1149052) & 0xFFFFFFFF;
$t7 = $l2 + 1149052; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = (unpack('V', $__hbM, $t7)[1]) >> (21 & 31);
$l4 = 35;
do {
do {
$t8 = ($l3 > 10);
if ($t8) { break 1; }
$t9 = $l5 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l4 = (unpack('V', $__hbM, $t9)[1]) >> (21 & 31);
$t10 = ($l3 === 0);
if ($t10) { break 2; }
} while (false);
$t11 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t11 + 4 > $__hbN) __oob($t11);
$l1 = (unpack('V', $__hbM, $t11)[1]) & 2097151;
} while (false);
do {
$t12 = ((($l4 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t12) { break 1; }
$l3 = ($l0 - $l1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
$t13 = (($l2 + 1145192) & 0xFFFFFFFF); if ($t13 + 1 > $__hbN) __oob($t13);
$l0 = ($l0 + (ord($__hbM[$t13]))) & 0xFFFFFFFF;
$t14 = ($l0 > $l3);
if ($t14) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t15 = ($l4 !== $l2);
if ($t15) { continue 1; }
break;
}
} while (false);
return $l2 & 1;
}

function f2966($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$l2 = (($l0 < 69821)) ? 0 : 5;
$t0 = $l2;
$l2 = ($l2 + 3) & 0xFFFFFFFF;
$t1 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1149100; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = (($l0 < ((unpack('V', $__hbM, $t1)[1]) & 2097151))) ? $t0 : $l2;
$t2 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t3 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1149100; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = (($l0 < ((unpack('V', $__hbM, $t3)[1]) & 2097151))) ? $t2 : $l2;
$t4 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t5 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1149100; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = (($l0 < ((unpack('V', $__hbM, $t5)[1]) & 2097151))) ? $t4 : $l2;
$t6 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1149100; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = ((unpack('V', $__hbM, $t6)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l4 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l3 = (((((int)(($l3 === $l4))) + ((int)(($l3 < $l4)))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l2 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l2 + 1149100) & 0xFFFFFFFF;
$t7 = $l2 + 1149100; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = (unpack('V', $__hbM, $t7)[1]) >> (21 & 31);
$l4 = 43;
do {
do {
$t8 = ($l3 > 9);
if ($t8) { break 1; }
$t9 = $l5 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l4 = (unpack('V', $__hbM, $t9)[1]) >> (21 & 31);
$t10 = ($l3 === 0);
if ($t10) { break 2; }
} while (false);
$t11 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t11 + 4 > $__hbN) __oob($t11);
$l1 = (unpack('V', $__hbM, $t11)[1]) & 2097151;
} while (false);
do {
$t12 = ((($l4 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t12) { break 1; }
$l3 = ($l0 - $l1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
$t13 = (($l2 + 1145227) & 0xFFFFFFFF); if ($t13 + 1 > $__hbN) __oob($t13);
$l0 = ($l0 + (ord($__hbM[$t13]))) & 0xFFFFFFFF;
$t14 = ($l0 > $l3);
if ($t14) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t15 = ($l4 !== $l2);
if ($t15) { continue 1; }
break;
}
} while (false);
return $l2 & 1;
}

function f2967($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 12; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$l4 = 7 << (32 & 63);
$t4 = $l3 + 24; $t5 = $l4 | ((($l3 + 8) & 0xFFFFFFFF)); if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l3 + 16; $t7 = $l4 | ((($l3 + 12) & 0xFFFFFFFF)); if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
f2957(1048693, ($l3 + 16) & 0xFFFFFFFF, $l2);
throw new \RuntimeException('wasm trap: unreachable');
}

function f2968($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
while (true) {
$t3 = $l9 & 1;
if ($t3) { break 2; }
do {
do {
$t4 = ($l2 < $l8);
if ($t4) { break 1; }
while (true) {
$l9 = ($l1 + $l8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$l10 = ($l2 - $l8) & 0xFFFFFFFF;
$t5 = ($l10 > 7);
if ($t5) { break 1; }
$t6 = ($l2 !== $l8);
if ($t6) { break 2; }
$l8 = $l2;
break 8;
} while (false);
$l0 = (($l9 + 3) & 0xFFFFFFFF) & 4294967292;
$t7 = ($l0 === $l9);
if ($t7) { break 2; }
$l0 = ($l0 - $l9) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
$t8 = (($l9 + $l11) & 0xFFFFFFFF); if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 10);
if ($t9) { break 6; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t10 = ($l0 !== $l11);
if ($t10) { continue 1; }
break;
}
$l12 = ($l10 + 4294967288) & 0xFFFFFFFF;
$t11 = ($l0 > $l12);
if ($t11) { break 4; }
break 3;
} while (false);
$l11 = 0;
while (true) {
$t12 = (($l9 + $l11) & 0xFFFFFFFF); if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) === 10);
if ($t13) { break 5; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t14 = ($l10 !== $l11);
if ($t14) { continue 1; }
break;
}
$l8 = $l2;
break 6;
} while (false);
$l12 = ($l10 + 4294967288) & 0xFFFFFFFF;
$l0 = 0;
} while (false);
while (true) {
$l11 = ($l9 + $l0) & 0xFFFFFFFF;
$t15 = $l11; if ($t15 + 4 > $__hbN) __oob($t15);
$l13 = unpack('V', $__hbM, $t15)[1];
$t16 = (($l11 + 4) & 0xFFFFFFFF); if ($t16 + 4 > $__hbN) __oob($t16);
$l11 = unpack('V', $__hbM, $t16)[1];
$t17 = ((((((16843008 - ($l13 ^ 168430090)) & 0xFFFFFFFF) | $l13) & (((16843008 - ($l11 ^ 168430090)) & 0xFFFFFFFF) | $l11)) & 2155905152) !== 2155905152);
if ($t17) { break 2; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$t18 = ($l0 <= $l12);
if ($t18) { continue 1; }
break;
}
} while (false);
do {
$t19 = ($l10 !== $l0);
if ($t19) { break 1; }
$l8 = $l2;
break 4;
} while (false);
while (true) {
do {
$t20 = (($l9 + $l0) & 0xFFFFFFFF); if ($t20 + 1 > $__hbN) __oob($t20);
$t21 = ((ord($__hbM[$t20])) !== 10);
if ($t21) { break 1; }
$l11 = $l0;
break 3;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t22 = ($l10 !== $l0);
if ($t22) { continue 1; }
break;
}
$l8 = $l2;
break 3;
} while (false);
$l0 = ($l11 + $l8) & 0xFFFFFFFF;
$l8 = ($l0 + 1) & 0xFFFFFFFF;
do {
$t23 = ($l0 >= $l2);
if ($t23) { break 1; }
$t24 = (($l9 + $l11) & 0xFFFFFFFF); if ($t24 + 1 > $__hbN) __oob($t24);
$t25 = ((ord($__hbM[$t24])) !== 10);
if ($t25) { break 1; }
$l9 = 0;
$l10 = $l8;
$l0 = $l8;
break 4;
} while (false);
$t26 = ($l8 <= $l2);
if ($t26) { continue 1; }
break;
}
} while (false);
$t27 = ($l2 === $l7);
if ($t27) { break 3; }
$l9 = 1;
$l10 = $l7;
$l0 = $l2;
} while (false);
do {
do {
$t28 = $l5; if ($t28 + 1 > $__hbN) __oob($t28);
$t29 = ((ord($__hbM[$t28])) === 0);
if ($t29) { break 1; }
$t30 = $l3 + 12; if ($t30 + 4 > $__hbN) __oob($t30);
global $__hbT;
$t31 = ($__hbT[unpack('V', $__hbM, $t30)[1]])($l4, 1162758, 4);
$t32 = $t31;
if ($t32) { break 2; }
} while (false);
$l13 = ($l0 - $l7) & 0xFFFFFFFF;
$l11 = 0;
do {
$t33 = ($l0 === $l7);
if ($t33) { break 1; }
$t34 = (((($l1 + $l0) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t34 + 1 > $__hbN) __oob($t34);
$l11 = (int)(((ord($__hbM[$t34])) === 10));
} while (false);
$l0 = ($l1 + $l7) & 0xFFFFFFFF;
$t35 = $l5; $t36 = $l11; if ($t35 + 1 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255);
$l7 = $l10;
$t37 = $l3 + 12; if ($t37 + 4 > $__hbN) __oob($t37);
global $__hbT;
$t38 = ($__hbT[unpack('V', $__hbM, $t37)[1]])($l4, $l0, $l13);
$t39 = ($t38 === 0);
if ($t39) { continue 2; }
} while (false);
break;
}
$l6 = 1;
} while (false);
return $l6;
}

function f2969($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l6 = 1;
do {
$t0 = $l0 + 4; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 5; if ($t2 + 1 > $__hbN) __oob($t2);
$l7 = ord($__hbM[$t2]);
do {
$t3 = $l0; if ($t3 + 4 > $__hbN) __oob($t3);
$l8 = unpack('V', $__hbM, $t3)[1];
$t4 = $l8 + 10; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = (ord($__hbM[$t4])) & 128;
if ($t5) { break 1; }
$l6 = 1;
$t6 = $l8; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = $l7 & 1;
$t7 = $l8 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = (unpack('V', $__hbM, $t7)[1]) + 12; if ($t8 + 4 > $__hbN) __oob($t8);
global $__hbT;
$t9 = ($__hbT[unpack('V', $__hbM, $t8)[1]])(unpack('V', $__hbM, $t6)[1], ($l7) ? 1145727 : 1145724, ($l7) ? 2 : 3);
$t10 = $t9;
if ($t10) { break 2; }
$t11 = $l8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l8 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = (unpack('V', $__hbM, $t12)[1]) + 12; if ($t13 + 4 > $__hbN) __oob($t13);
global $__hbT;
$t14 = ($__hbT[unpack('V', $__hbM, $t13)[1]])(unpack('V', $__hbM, $t11)[1], $l1, $l2);
$t15 = $t14;
if ($t15) { break 2; }
$t16 = $l8; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l8 + 4; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = (unpack('V', $__hbM, $t17)[1]) + 12; if ($t18 + 4 > $__hbN) __oob($t18);
global $__hbT;
$t19 = ($__hbT[unpack('V', $__hbM, $t18)[1]])(unpack('V', $__hbM, $t16)[1], 1145729, 2);
$t20 = $t19;
if ($t20) { break 2; }
$t21 = $l4 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
global $__hbT;
$t22 = ($__hbT[unpack('V', $__hbM, $t21)[1]])($l3, $l8);
$l6 = $t22;
break 2;
} while (false);
$l6 = 1;
do {
$t23 = $l7 & 1;
if ($t23) { break 1; }
$t24 = $l8; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l8 + 4; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = (unpack('V', $__hbM, $t25)[1]) + 12; if ($t26 + 4 > $__hbN) __oob($t26);
global $__hbT;
$t27 = ($__hbT[unpack('V', $__hbM, $t26)[1]])(unpack('V', $__hbM, $t24)[1], 1145731, 3);
$t28 = $t27;
if ($t28) { break 2; }
} while (false);
$l6 = 1;
$t29 = $l5 + 15; $t30 = 1; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
$t31 = $l5 + 20; $t32 = 1145744; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l8; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l5; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = $l8 + 8; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l5 + 24; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
$t39 = $l5 + 8; $t40 = ($l5 + 15) & 0xFFFFFFFF; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l5 + 16; $t42 = $l5; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = f2968($l5, $l1, $l2);
$t44 = $t43;
if ($t44) { break 1; }
$t45 = f2968($l5, 1145729, 2);
$t46 = $t45;
if ($t46) { break 1; }
$t47 = $l4 + 12; if ($t47 + 4 > $__hbN) __oob($t47);
global $__hbT;
$t48 = ($__hbT[unpack('V', $__hbM, $t47)[1]])($l3, ($l5 + 16) & 0xFFFFFFFF);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = $l5 + 16; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = $l5 + 20; if ($t51 + 4 > $__hbN) __oob($t51);
$t52 = (unpack('V', $__hbM, $t51)[1]) + 12; if ($t52 + 4 > $__hbN) __oob($t52);
global $__hbT;
$t53 = ($__hbT[unpack('V', $__hbM, $t52)[1]])(unpack('V', $__hbM, $t50)[1], 1145734, 2);
$l6 = $t53;
} while (false);
$t54 = $l0 + 5; $t55 = 1; if ($t54 + 1 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255);
$t56 = $l0 + 4; $t57 = $l6; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
return $l0;
}

function f2970($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = $l1 & 63;
$l1 = ($l3 << (1 & 31)) & 0xFFFFFFFF;
$t2 = $l1 + 1150776; if ($t2 + 2 > $__hbN) __oob($t2);
$l4 = (ord($__hbM[$t2]) | (ord($__hbM[$t2 + 1]) << 8));
$l5 = $l4 >> (11 & 31);
do {
$t3 = $l1 + 1150778; if ($t3 + 2 > $__hbN) __oob($t3);
$l1 = ((ord($__hbM[$t3]) | (ord($__hbM[$t3 + 1]) << 8))) & 2047;
$l6 = $l4 & 2047;
$t4 = ((($l1 - $l6) & 0xFFFFFFFF) === 0);
if ($t4) { break 1; }
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$l8 = ($l6 - $l1) & 0xFFFFFFFF;
$l1 = 0;
do {
do {
while (true) {
$l4 = ($l6 + $l1) & 0xFFFFFFFF;
$t5 = ($l4 === 1308);
if ($t5) { break 4; }
$t6 = ($l2 === $l1);
if ($t6) { break 2; }
$t7 = ($l1 === 768);
if ($t7) { break 3; }
do {
$t8 = (($l7 + $l1) & 0xFFFFFFFF); if ($t8 + 1 > $__hbN) __oob($t8);
$l9 = ord($__hbM[$t8]);
$t9 = (($l4 + 1150906) & 0xFFFFFFFF); if ($t9 + 1 > $__hbN) __oob($t9);
$l4 = ord($__hbM[$t9]);
$t10 = ($l9 !== ($l4 & 255));
if ($t10) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t11 = ((($l8 + $l1) & 0xFFFFFFFF) === 0);
if ($t11) { break 5; }
continue 2;
} while (false);
break;
}
$l5 = ($l5 - ((int)(($l9 < ($l4 & 255))))) & 0xFFFFFFFF;
break 3;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
f2967(768, 768, 1152216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l0 + 7) & 0xFFFFFFFF;
$l2 = ($l4 + $l5) & 0xFFFFFFFF;
$l10 = $l3;
$l11 = 0;
while (true) {
do {
do {
do {
$t12 = ((($l1 + 1) & 0xFFFFFFFF) >= 769);
if ($t12) { break 1; }
$t13 = (((($l4 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); if ($t13 + 1 > $__hbN) __oob($t13);
$l12 = __add64(((ord($__hbM[$t13])) << ($l10 & 63)), $l11);
$l11 = __divu64($l12, 10);
$l13 = __add64($l12, (__mul64($l11, -10)));
$t14 = ((($l5 + $l1) & 0xFFFFFFFF) < 768);
if ($t14) { break 2; }
$t15 = ($l13 === 0);
if ($t15) { break 3; }
$t16 = $l0 + 776; $t17 = 1; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
break 3;
} while (false);
f2967($l1, 768, 1145784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = (((($l2 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); $t19 = $l13; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t20 = ($l1 !== 4294967295);
if ($t20) { continue 1; }
break;
}
do {
$t21 = __ltu64($l12, 10);
if ($t21) { break 1; }
$l1 = ($l5 + 7) & 0xFFFFFFFF;
while (true) {
$l12 = $l11;
$l11 = __divu64($l12, 10);
$l13 = __add64($l12, (__mul64($l11, -10)));
do {
do {
$t22 = ((($l1 + 4294967288) & 0xFFFFFFFF) < 768);
if ($t22) { break 1; }
$t23 = ($l13 === 0);
if ($t23) { break 2; }
$t24 = $l0 + 776; $t25 = 1; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
break 2;
} while (false);
$t26 = (($l0 + $l1) & 0xFFFFFFFF); $t27 = $l13; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t28 = !__ltu64($l12, 10);
if ($t28) { continue 1; }
break;
}
} while (false);
$t29 = $l0 + 4; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l0 + 4; $t31 = ((unpack('V', $__hbM, $t29)[1]) + $l5) & 0xFFFFFFFF; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; if ($t32 + 4 > $__hbN) __oob($t32);
$l5 = ((unpack('V', $__hbM, $t32)[1]) + $l5) & 0xFFFFFFFF;
$l1 = (($l5 < 768)) ? $l5 : 768;
$t33 = $l0; $t34 = $l1; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = ($l5 === 0);
if ($t35) { break 1; }
while (true) {
do {
do {
$t36 = ($l1 > 768);
if ($t36) { break 1; }
$t37 = (((($l0 + $l1) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF); if ($t37 + 1 > $__hbN) __oob($t37);
$t38 = ((ord($__hbM[$t37])) === 0);
if ($t38) { break 2; }
break 4;
} while (false);
f2967(($l1 + 4294967295) & 0xFFFFFFFF, 768, 1145768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t39 = $l0; $t40 = $l1; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1;
if ($t41) { continue 1; }
break;
}
} while (false);
}

function f2971($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($l1 & 63);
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
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l1 = 0;
$l3 = 0;
while (true) {
$t2 = ($l1 === 768);
if ($t2) { break 7; }
$l8 = ($l0 + $l1) & 0xFFFFFFFF;
$t3 = (($l8 + 8) & 0xFFFFFFFF); if ($t3 + 1 > $__hbN) __oob($t3);
$l3 = __add64((__mul64($l3, 10)), (ord($__hbM[$t3])));
$t4 = (((int)(((__shru64($l3, $l2)) === 0))) === 0);
if ($t4) { break 3; }
$t5 = ($l7 === $l1);
if ($t5) { break 2; }
$t6 = (($l8 + 9) & 0xFFFFFFFF); if ($t6 + 1 > $__hbN) __oob($t6);
$l3 = __add64((__mul64($l3, 10)), (ord($__hbM[$t6])));
$t7 = ((__shru64($l3, $l2)) !== 0);
if ($t7) { break 5; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$t8 = ($l6 !== $l1);
if ($t8) { continue 1; }
break;
}
} while (false);
$t9 = ($l3 === 0);
if ($t9) { break 8; }
$t10 = ((__shru64($l3, $l2)) === 0);
if ($t10) { break 2; }
$l7 = $l6;
break 4;
} while (false);
$l7 = ($l1 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l7 = $l6;
while (true) {
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l3 = __mul64($l3, 10);
$t11 = ((__shru64($l3, $l2)) === 0);
if ($t11) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l1 + 2) & 0xFFFFFFFF;
} while (false);
$t12 = $l0 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = ((((unpack('V', $__hbM, $t12)[1]) - $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t13 = $l0 + 4; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
do {
do {
$t15 = (__s32($l1) < __s32(4294965249));
if ($t15) { break 1; }
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l4 = (-1 << ($l2 & 63)) ^ -1;
$l8 = 0;
do {
$t16 = ($l6 <= $l7);
if ($t16) { break 1; }
$l1 = 0;
$l8 = (768 - $l7) & 0xFFFFFFFF;
$l10 = (($l8 > 768)) ? 0 : $l8;
$l11 = ($l7 - $l6) & 0xFFFFFFFF;
$l12 = ($l9 + $l7) & 0xFFFFFFFF;
$l8 = ($l6 - $l7) & 0xFFFFFFFF;
while (true) {
$t17 = ($l10 === $l1);
if ($t17) { break 6; }
$t18 = (($l12 + $l1) & 0xFFFFFFFF); if ($t18 + 1 > $__hbN) __oob($t18);
$l5 = ord($__hbM[$t18]);
$t19 = (($l9 + $l1) & 0xFFFFFFFF); $t20 = __shru64($l3, $l2); if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$l3 = __add64($l5, (__mul64(($l3 & $l4), 10)));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t21 = ($l11 + $l1) & 0xFFFFFFFF;
if ($t21) { continue 1; }
break;
}
} while (false);
$t22 = ($l3 === 0);
if ($t22) { break 5; }
break 2;
} while (false);
$t23 = $l0 + 776; $t24 = 0; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$t25 = $l0; $t26 = 0; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
break 5;
} while (false);
while (true) {
$l5 = $l3;
$l3 = __mul64(($l5 & $l4), 10);
$l1 = ((__shru64($l5, $l2)) & 0xFFFFFFFF);
do {
do {
$t27 = ($l8 < 768);
if ($t27) { break 1; }
$t28 = (($l1 & 255) === 0);
if ($t28) { break 2; }
$t29 = $l0 + 776; $t30 = 1; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
break 2;
} while (false);
$t31 = (($l9 + $l8) & 0xFFFFFFFF); $t32 = $l1; if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
} while (false);
$t33 = ($l3 === 0);
if ($t33) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967(768, 768, 1145800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967(($l7 + $l1) & 0xFFFFFFFF, 768, 1145816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = $l0; $t35 = $l8; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = ($l8 === 0);
if ($t36) { break 1; }
$l1 = ($l8 + 7) & 0xFFFFFFFF;
$l8 = (int)(($l8 > 768));
do {
while (true) {
$t37 = $l8;
if ($t37) { break 2; }
$t38 = (($l0 + $l1) & 0xFFFFFFFF); if ($t38 + 1 > $__hbN) __oob($t38);
$t39 = ord($__hbM[$t38]);
if ($t39) { break 3; }
$t40 = $l0; $t41 = ($l1 + 4294967288) & 0xFFFFFFFF; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t42 = ($l1 === 7);
if ($t42) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967(($l1 + 4294967288) & 0xFFFFFFFF, 768, 1145768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2972($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = (__s32($l3) < __s32(0));
if ($t3) { break 1; }
$l1 = -1;
$t4 = ($l3 > 18);
if ($t4) { break 1; }
do {
do {
$t5 = $l3;
if ($t5) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
do {
$t6 = ($l3 !== 1);
if ($t6) { break 1; }
$l4 = 0;
$l1 = 0;
break 2;
} while (false);
$l5 = $l3 & 1;
$l6 = $l3 & 30;
$l7 = 0;
$l1 = 0;
while (true) {
$l1 = __mul64($l1, 10);
do {
$l4 = $l7;
$t7 = ($l4 >= $l2);
if ($t7) { break 1; }
$t8 = (((($l0 + $l4) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); if ($t8 + 1 > $__hbN) __oob($t8);
$l1 = __add64($l1, (ord($__hbM[$t8])));
} while (false);
$l1 = __mul64($l1, 10);
do {
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t9 = ($l7 >= $l2);
if ($t9) { break 1; }
$t10 = (((($l0 + $l4) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF); if ($t10 + 1 > $__hbN) __oob($t10);
$l1 = __add64($l1, (ord($__hbM[$t10])));
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t11 = ($l7 !== $l6);
if ($t11) { continue 1; }
break;
}
$t12 = ($l5 === 0);
if ($t12) { break 2; }
$l4 = ($l4 + 2) & 0xFFFFFFFF;
} while (false);
$l1 = __mul64($l1, 10);
$t13 = ($l4 >= $l2);
if ($t13) { break 1; }
$t14 = (((($l0 + 8) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF); if ($t14 + 1 > $__hbN) __oob($t14);
$l1 = __add64($l1, (ord($__hbM[$t14])));
} while (false);
$t15 = ($l3 >= $l2);
if ($t15) { break 1; }
$l7 = ($l0 + $l3) & 0xFFFFFFFF;
$t16 = $l7 + 8; if ($t16 + 1 > $__hbN) __oob($t16);
$l4 = ord($__hbM[$t16]);
do {
do {
do {
$t17 = ((($l3 + 1) & 0xFFFFFFFF) !== $l2);
if ($t17) { break 1; }
$t18 = (($l4 & 255) === 5);
if ($t18) { break 2; }
} while (false);
$t19 = (($l4 & 255) > 4);
if ($t19) { break 2; }
break 3;
} while (false);
$t20 = $l0 + 776; if ($t20 + 1 > $__hbN) __oob($t20);
$t21 = ord($__hbM[$t20]);
if ($t21) { break 1; }
$t22 = ($l3 === 0);
if ($t22) { break 2; }
$t23 = (((($l7 + 8) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t23 + 1 > $__hbN) __oob($t23);
$t24 = (((ord($__hbM[$t23])) & 1) === 0);
if ($t24) { break 2; }
} while (false);
$l1 = __add64($l1, 1);
} while (false);
return $l1;
}

function f2973($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
do {
do {
$t0 = $l1;
if ($t0) { break 1; }
$l6 = ($l5 + 1) & 0xFFFFFFFF;
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$l8 = 45;
break 2;
} while (false);
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l7 = unpack('V', $__hbM, $t2)[1];
$l1 = $l7 & 2097152;
$l8 = ($l1) ? 43 : 4294967295;
$l6 = (($l1 >> (21 & 31)) + $l5) & 0xFFFFFFFF;
} while (false);
do {
do {
$t3 = $l7 & 8388608;
if ($t3) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
do {
$t4 = ($l3 < 16);
if ($t4) { break 1; }
$t5 = f2974($l2, $l3);
$l1 = $t5;
break 2;
} while (false);
do {
$t6 = $l3;
if ($t6) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l9 = $l3 & 3;
$l10 = 0;
$l1 = 0;
do {
$t7 = ($l3 < 4);
if ($t7) { break 1; }
$l11 = $l3 & 12;
$l10 = 0;
$l1 = 0;
while (true) {
$l12 = ($l2 + $l10) & 0xFFFFFFFF;
$t8 = $l12; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = (($l12 + 1) & 0xFFFFFFFF); if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = (($l12 + 2) & 0xFFFFFFFF); if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = (($l12 + 3) & 0xFFFFFFFF); if ($t11 + 1 > $__hbN) __oob($t11);
$l1 = ((((((($l1 + ((int)((__s32((__s8_32(ord($__hbM[$t8])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t9])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t10])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t11])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l10 = ($l10 + 4) & 0xFFFFFFFF;
$t12 = ($l11 !== $l10);
if ($t12) { continue 1; }
break;
}
$t13 = ($l9 === 0);
if ($t13) { break 2; }
} while (false);
$l12 = ($l2 + $l10) & 0xFFFFFFFF;
while (true) {
$t14 = $l12; if ($t14 + 1 > $__hbN) __oob($t14);
$l1 = ($l1 + ((int)((__s32((__s8_32(ord($__hbM[$t14])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t15 = $l9;
if ($t15) { continue 1; }
break;
}
} while (false);
$l6 = ($l1 + $l6) & 0xFFFFFFFF;
} while (false);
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
$t16 = $l0 + 12; if ($t16 + 2 > $__hbN) __oob($t16);
$l12 = (ord($__hbM[$t16]) | (ord($__hbM[$t16 + 1]) << 8));
$t17 = ($l6 >= $l12);
if ($t17) { break 1; }
$t18 = $l7 & 16777216;
if ($t18) { break 5; }
$l13 = ($l12 - $l6) & 0xFFFFFFFF;
$l6 = 0;
$t19 = ($l7 >> (29 & 31)) & 3;
if ($t19 === 0) { break 4; } elseif ($t19 === 1) { break 2; } elseif ($t19 === 2) { break 3; } elseif ($t19 === 3) { break 2; } else { break 4; }
} while (false);
$t20 = $l0; if ($t20 + 4 > $__hbN) __oob($t20);
$l1 = unpack('V', $__hbM, $t20)[1];
$t21 = $l0 + 4; if ($t21 + 4 > $__hbN) __oob($t21);
$l12 = unpack('V', $__hbM, $t21)[1];
$t22 = f2975($l1, $l12, $l8, $l2, $l3);
$t23 = ($t22 === 0);
if ($t23) { break 8; }
$s0 = 1;
return $s0;
} while (false);
$l6 = $l13;
break 2;
} while (false);
$l6 = ($l13 & 65534) >> (1 & 31);
} while (false);
$l9 = $l7 & 2097151;
$t24 = $l0 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
$l11 = unpack('V', $__hbM, $t24)[1];
$t25 = $l0; if ($t25 + 4 > $__hbN) __oob($t25);
$l12 = unpack('V', $__hbM, $t25)[1];
$l10 = $l6 & 65535;
$t26 = ($l10 === 0);
if ($t26) { break 2; }
$t27 = $l11 + 16; if ($t27 + 4 > $__hbN) __oob($t27);
$l0 = unpack('V', $__hbM, $t27)[1];
$l1 = 0;
$l7 = 1;
while (true) {
global $__hbT;
$t28 = ($__hbT[$l0])($l12, $l9);
$t29 = $t28;
if ($t29) { break 7; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t30 = (($l1 & 65535) >= $l10);
if ($t30) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = $l0 + 8; if ($t31 + 8 > $__hbN) __oob($t31);
$l14 = unpack('P', $__hbM, $t31)[1];
$t32 = $l0 + 8; $t33 = ((($l14 & 0xFFFFFFFF)) & 2682257408) | 536870960; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$l7 = 1;
$t34 = $l0; if ($t34 + 4 > $__hbN) __oob($t34);
$l9 = unpack('V', $__hbM, $t34)[1];
$t35 = $l0 + 4; if ($t35 + 4 > $__hbN) __oob($t35);
$l11 = unpack('V', $__hbM, $t35)[1];
$t36 = f2975($l9, $l11, $l8, $l2, $l3);
$t37 = $t36;
if ($t37) { break 5; }
$t38 = ($l12 === ($l6 & 65535));
if ($t38) { break 3; }
$t39 = $l11 + 16; if ($t39 + 4 > $__hbN) __oob($t39);
$l10 = unpack('V', $__hbM, $t39)[1];
$l1 = 0;
$l12 = (($l12 - $l6) & 0xFFFFFFFF) & 65535;
break 2;
} while (false);
$l7 = 1;
$t40 = f2975($l12, $l11, $l8, $l2, $l3);
$t41 = $t40;
if ($t41) { break 4; }
$t42 = $l11 + 12; if ($t42 + 4 > $__hbN) __oob($t42);
global $__hbT;
$t43 = ($__hbT[unpack('V', $__hbM, $t42)[1]])($l12, $l4, $l5);
$t44 = $t43;
if ($t44) { break 4; }
do {
$t45 = (($l13 & 65535) !== ($l6 & 65535));
if ($t45) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t46 = $l11 + 16; if ($t46 + 4 > $__hbN) __oob($t46);
$l10 = unpack('V', $__hbM, $t46)[1];
$l1 = 0;
$l0 = (($l13 - $l6) & 0xFFFFFFFF) & 65535;
while (true) {
global $__hbT;
$t47 = ($__hbT[$l10])($l12, $l9);
$l7 = $t47;
$t48 = $l7;
if ($t48) { break 5; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t49 = (($l1 & 65535) < $l0);
if ($t49) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
while (true) {
global $__hbT;
$t50 = ($__hbT[$l10])($l9, 48);
$t51 = $t50;
if ($t51) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t52 = (($l1 & 65535) >= $l12);
if ($t52) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 1;
return $s0;
} while (false);
$t53 = $l11 + 12; if ($t53 + 4 > $__hbN) __oob($t53);
global $__hbT;
$t54 = ($__hbT[unpack('V', $__hbM, $t53)[1]])($l9, $l4, $l5);
$t55 = $t54;
if ($t55) { break 2; }
$t56 = $l0 + 8; $t57 = $l14; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$s0 = 0;
return $s0;
} while (false);
$t58 = $l12 + 12; if ($t58 + 4 > $__hbN) __oob($t58);
global $__hbT;
$t59 = ($__hbT[unpack('V', $__hbM, $t58)[1]])($l1, $l4, $l5);
$l7 = $t59;
} while (false);
return $l7;
}

function f2974($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
$l2 = (($l0 + 3) & 0xFFFFFFFF) & 4294967292;
$l3 = ($l2 - $l0) & 0xFFFFFFFF;
$t0 = ($l1 < $l3);
if ($t0) { break 1; }
$l4 = ($l1 - $l3) & 0xFFFFFFFF;
$l5 = $l4 >> (2 & 31);
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$l6 = $l4 & 3;
$l7 = 0;
$l1 = 0;
do {
$t2 = ($l2 === $l0);
if ($t2) { break 1; }
$l8 = 0;
$l1 = 0;
do {
$l9 = ($l0 - $l2) & 0xFFFFFFFF;
$t3 = ($l9 > 4294967292);
if ($t3) { break 1; }
$l8 = 0;
$l1 = 0;
while (true) {
$l2 = ($l0 + $l8) & 0xFFFFFFFF;
$t4 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = (($l2 + 1) & 0xFFFFFFFF); if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (($l2 + 2) & 0xFFFFFFFF); if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = (($l2 + 3) & 0xFFFFFFFF); if ($t7 + 1 > $__hbN) __oob($t7);
$l1 = ((((((($l1 + ((int)((__s32((__s8_32(ord($__hbM[$t4])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t5])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t6])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t7])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$t8 = $l8;
if ($t8) { continue 1; }
break;
}
} while (false);
$l2 = ($l0 + $l8) & 0xFFFFFFFF;
while (true) {
$t9 = $l2; if ($t9 + 1 > $__hbN) __oob($t9);
$l1 = ($l1 + ((int)((__s32((__s8_32(ord($__hbM[$t9])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t10 = $l9;
if ($t10) { continue 1; }
break;
}
} while (false);
$l9 = ($l0 + $l3) & 0xFFFFFFFF;
do {
$t11 = ($l6 === 0);
if ($t11) { break 1; }
$l2 = ($l9 + ($l4 & 2147483644)) & 0xFFFFFFFF;
$t12 = $l2; if ($t12 + 1 > $__hbN) __oob($t12);
$l7 = (int)((__s32((__s8_32(ord($__hbM[$t12])))) > __s32(4294967231)));
$t13 = ($l6 === 1);
if ($t13) { break 1; }
$t14 = $l2 + 1; if ($t14 + 1 > $__hbN) __oob($t14);
$l7 = ($l7 + ((int)((__s32((__s8_32(ord($__hbM[$t14])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$t15 = ($l6 === 2);
if ($t15) { break 1; }
$t16 = $l2 + 2; if ($t16 + 1 > $__hbN) __oob($t16);
$l7 = ($l7 + ((int)((__s32((__s8_32(ord($__hbM[$t16])))) > __s32(4294967231))))) & 0xFFFFFFFF;
} while (false);
$l8 = ($l7 + $l1) & 0xFFFFFFFF;
while (true) {
$l3 = $l9;
$t17 = ($l5 === 0);
if ($t17) { break 3; }
$l7 = (($l5 < 192)) ? $l5 : 192;
$l6 = $l7 & 3;
do {
do {
$l4 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
$l1 = $l4 & 1008;
$t18 = $l1;
if ($t18) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l0 = ($l3 + $l1) & 0xFFFFFFFF;
$l2 = 0;
$l1 = $l3;
while (true) {
$t19 = (($l1 + 12) & 0xFFFFFFFF); if ($t19 + 4 > $__hbN) __oob($t19);
$l9 = unpack('V', $__hbM, $t19)[1];
$t20 = (($l1 + 8) & 0xFFFFFFFF); if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = ((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009;
$l9 = unpack('V', $__hbM, $t20)[1];
$t22 = (($l1 + 4) & 0xFFFFFFFF); if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = ((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009;
$l9 = unpack('V', $__hbM, $t22)[1];
$t24 = $l1; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = ((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009;
$l9 = unpack('V', $__hbM, $t24)[1];
$l2 = ($t21 + (($t23 + (($t25 + (((((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009) + $l2) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$t26 = ($l1 !== $l0);
if ($t26) { continue 1; }
break;
}
} while (false);
$l5 = ($l5 - $l7) & 0xFFFFFFFF;
$l9 = ($l3 + $l4) & 0xFFFFFFFF;
$l8 = (((__mul32((((($l2 >> (8 & 31)) & 16711935) + ($l2 & 16711935)) & 0xFFFFFFFF), 65537)) >> (16 & 31)) + $l8) & 0xFFFFFFFF;
$t27 = ($l6 === 0);
if ($t27) { continue 1; }
break;
}
$l2 = ($l3 + ((($l7 & 252) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t28 = $l2; if ($t28 + 4 > $__hbN) __oob($t28);
$l1 = unpack('V', $__hbM, $t28)[1];
$l1 = ((($l1 ^ 4294967295) >> (7 & 31)) | ($l1 >> (6 & 31))) & 16843009;
do {
$t29 = ($l6 === 1);
if ($t29) { break 1; }
$t30 = $l2 + 4; if ($t30 + 4 > $__hbN) __oob($t30);
$l9 = unpack('V', $__hbM, $t30)[1];
$l1 = ((((($l9 ^ 4294967295) >> (7 & 31)) | ($l9 >> (6 & 31))) & 16843009) + $l1) & 0xFFFFFFFF;
$t31 = ($l6 === 2);
if ($t31) { break 1; }
$t32 = $l2 + 8; if ($t32 + 4 > $__hbN) __oob($t32);
$l2 = unpack('V', $__hbM, $t32)[1];
$l1 = ((((($l2 ^ 4294967295) >> (7 & 31)) | ($l2 >> (6 & 31))) & 16843009) + $l1) & 0xFFFFFFFF;
} while (false);
$l8 = (((__mul32((((($l1 >> (8 & 31)) & 459007) + ($l1 & 16711935)) & 0xFFFFFFFF), 65537)) >> (16 & 31)) + $l8) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t33 = $l1;
if ($t33) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = $l1 & 3;
$l9 = 0;
$l8 = 0;
do {
$t34 = ($l1 < 4);
if ($t34) { break 1; }
$l5 = $l1 & 4294967292;
$l8 = 0;
$l9 = 0;
while (true) {
$l1 = ($l0 + $l9) & 0xFFFFFFFF;
$t35 = $l1; if ($t35 + 1 > $__hbN) __oob($t35);
$t36 = (($l1 + 1) & 0xFFFFFFFF); if ($t36 + 1 > $__hbN) __oob($t36);
$t37 = (($l1 + 2) & 0xFFFFFFFF); if ($t37 + 1 > $__hbN) __oob($t37);
$t38 = (($l1 + 3) & 0xFFFFFFFF); if ($t38 + 1 > $__hbN) __oob($t38);
$l8 = ((((((($l8 + ((int)((__s32((__s8_32(ord($__hbM[$t35])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t36])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t37])))) > __s32(4294967231))))) & 0xFFFFFFFF) + ((int)((__s32((__s8_32(ord($__hbM[$t38])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$t39 = ($l5 !== $l9);
if ($t39) { continue 1; }
break;
}
$t40 = ($l2 === 0);
if ($t40) { break 2; }
} while (false);
$l1 = ($l0 + $l9) & 0xFFFFFFFF;
while (true) {
$t41 = $l1; if ($t41 + 1 > $__hbN) __oob($t41);
$l8 = ($l8 + ((int)((__s32((__s8_32(ord($__hbM[$t41])))) > __s32(4294967231))))) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t42 = $l2;
if ($t42) { continue 1; }
break;
}
} while (false);
return $l8;
}

function f2975($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
do {
$t0 = ($l2 === 4294967295);
if ($t0) { break 1; }
$t1 = $l1 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
global $__hbT;
$t2 = ($__hbT[unpack('V', $__hbM, $t1)[1]])($l0, $l2);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t4 = $l3;
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t5 = $l1 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
global $__hbT;
$t6 = ($__hbT[unpack('V', $__hbM, $t5)[1]])($l0, $l3, $l4);
return $t6;
}

function f2976($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l6 = 1;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l8 = unpack('V', $__hbM, $t1)[1];
$t2 = $l8 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l9 = unpack('V', $__hbM, $t2)[1];
global $__hbT;
$t3 = ($__hbT[$l9])($l7, $l1, $l2);
$t4 = $t3;
if ($t4) { break 1; }
do {
do {
$t5 = $l0 + 10; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (ord($__hbM[$t5])) & 128;
if ($t6) { break 1; }
$l6 = 1;
global $__hbT;
$t7 = ($__hbT[$l9])($l7, 1145737, 1);
$t8 = $t7;
if ($t8) { break 3; }
$t9 = $l4 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
global $__hbT;
$t10 = ($__hbT[unpack('V', $__hbM, $t9)[1]])($l3, $l0);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
break 3;
} while (false);
global $__hbT;
$t12 = ($__hbT[$l9])($l7, 1145738, 2);
$t13 = $t12;
if ($t13) { break 2; }
$l6 = 1;
$t14 = $l5 + 15; $t15 = 1; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l5 + 4; $t17 = $l8; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5; $t19 = $l7; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 20; $t21 = 1145744; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 8; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l5 + 24; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l5 + 8; $t26 = ($l5 + 15) & 0xFFFFFFFF; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 16; $t28 = $l5; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 12; if ($t29 + 4 > $__hbN) __oob($t29);
global $__hbT;
$t30 = ($__hbT[unpack('V', $__hbM, $t29)[1]])($l3, ($l5 + 16) & 0xFFFFFFFF);
$t31 = $t30;
if ($t31) { break 2; }
$t32 = $l5 + 16; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l5 + 20; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = (unpack('V', $__hbM, $t33)[1]) + 12; if ($t34 + 4 > $__hbN) __oob($t34);
global $__hbT;
$t35 = ($__hbT[unpack('V', $__hbM, $t34)[1]])(unpack('V', $__hbM, $t32)[1], 1145734, 2);
$t36 = $t35;
if ($t36) { break 2; }
} while (false);
do {
$t37 = $l2;
if ($t37) { break 1; }
$t38 = $l0 + 10; if ($t38 + 1 > $__hbN) __oob($t38);
$t39 = (ord($__hbM[$t38])) & 128;
if ($t39) { break 1; }
$l6 = 1;
$t40 = $l0; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = $l0 + 4; if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = (unpack('V', $__hbM, $t41)[1]) + 12; if ($t42 + 4 > $__hbN) __oob($t42);
global $__hbT;
$t43 = ($__hbT[unpack('V', $__hbM, $t42)[1]])(unpack('V', $__hbM, $t40)[1], 1145740, 1);
$t44 = $t43;
if ($t44) { break 2; }
} while (false);
$t45 = $l0; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = $l0 + 4; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = (unpack('V', $__hbM, $t46)[1]) + 12; if ($t47 + 4 > $__hbN) __oob($t47);
global $__hbT;
$t48 = ($__hbT[unpack('V', $__hbM, $t47)[1]])(unpack('V', $__hbM, $t45)[1], 1145736, 1);
$l6 = $t48;
} while (false);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
return $l6;
}

function f2977($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l7 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l7;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (unpack('V', $__hbM, $t1)[1]) + 12; if ($t2 + 4 > $__hbN) __oob($t2);
global $__hbT;
$t3 = ($__hbT[unpack('V', $__hbM, $t2)[1]])(unpack('V', $__hbM, $t0)[1], $l1, $l2);
$l2 = $t3;
$t4 = $l7 + 13; $t5 = 0; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = $l7 + 12; $t7 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l7 + 8; $t9 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = f2969(($l7 + 8) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$l6 = $t10;
$t11 = $l7 + 13; if ($t11 + 1 > $__hbN) __oob($t11);
$l2 = ord($__hbM[$t11]);
$t12 = $l7 + 12; if ($t12 + 1 > $__hbN) __oob($t12);
$l1 = ord($__hbM[$t12]);
$l0 = $l2 | $l1;
do {
$t13 = ($l2 !== 1);
if ($t13) { break 1; }
$t14 = $l1 & 1;
if ($t14) { break 1; }
do {
$t15 = $l6; if ($t15 + 4 > $__hbN) __oob($t15);
$l0 = unpack('V', $__hbM, $t15)[1];
$t16 = $l0 + 10; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = (ord($__hbM[$t16])) & 128;
if ($t17) { break 1; }
$t18 = $l0; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l0 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = (unpack('V', $__hbM, $t19)[1]) + 12; if ($t20 + 4 > $__hbN) __oob($t20);
global $__hbT;
$t21 = ($__hbT[unpack('V', $__hbM, $t20)[1]])(unpack('V', $__hbM, $t18)[1], 1145741, 2);
$l0 = $t21;
break 2;
} while (false);
$t22 = $l0; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l0 + 4; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = (unpack('V', $__hbM, $t23)[1]) + 12; if ($t24 + 4 > $__hbN) __oob($t24);
global $__hbT;
$t25 = ($__hbT[unpack('V', $__hbM, $t24)[1]])(unpack('V', $__hbM, $t22)[1], 1145723, 1);
$l0 = $t25;
} while (false);
$__hbG0 = ($l7 + 16) & 0xFFFFFFFF;
return $l0 & 1;
}

